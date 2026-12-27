<?php

namespace Webkul\LocalApi\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Webkul\Core\Models\CoreConfig;
use Webkul\Core\Models\SubscribersList;
use Webkul\Marketing\Helpers\Campaign as CampaignHelper;
use Webkul\Marketing\Mail\NewsletterMail;
use Webkul\Marketing\Models\Campaign;
use Webkul\Poll\Models\Poll;
use Webkul\Sales\Models\Order;
use Webkul\Sales\Models\Shipment;

/**
 * Local-only admin API, bearer-token guarded (LOCAL_API_TOKEN in .env).
 * The machine this serves on must not expose it publicly; the token has
 * full admin power (config writes, cache clears).
 */
class LocalApiController extends BaseController
{
    /**
     * Core config read: GET config/{key}
     */
    public function getConfig(string $key)
    {
        return response()->json(['key' => $key, 'value' => core()->getConfigData($key)]);
    }

    /**
     * Core config write, single or bulk: POST config
     * {key, value} or {configs: {key: value, ...}}
     */
    public function setConfig()
    {
        $configs = request()->input('configs', []);

        if ($key = request()->input('key')) {
            $configs[$key] = request()->input('value');
        }

        if (empty($configs)) {
            return response()->json(['error' => 'no config given'], 422);
        }

        // channel-scoped fields (the admin's channel_based: true ones) store
        // their row with channel_code set — write through the same shape,
        // else reads resolve to the field default and silently null out.
        $channelCode = request()->input('channel_code', 'default');

        foreach ($configs as $key => $value) {
            CoreConfig::updateOrCreate(
                ['code' => $key, 'channel_code' => $channelCode],
                ['value' => $value]
            );
        }

        Artisan::call('cache:clear');

        return response()->json(['saved' => array_keys($configs)]);
    }

    /**
     * Cache clears: POST cache/clear {what: all|response|config|view|...}
     */
    public function clearCache()
    {
        $what = request()->input('what', 'all');

        $commands = [
            'all' => ['responsecache:clear', 'cache:clear', 'config:clear', 'view:clear', 'optimize:clear'],
            'response' => ['responsecache:clear'],
            'config' => ['config:clear', 'cache:clear'],
            'view' => ['view:clear'],
        ];

        if (! isset($commands[$what])) {
            return response()->json(['error' => "unknown cache: $what"], 422);
        }

        foreach ($commands[$what] as $command) {
            Artisan::call($command);
        }

        return response()->json(['cleared' => $what]);
    }

    /**
     * Poll list: GET polls
     */
    public function polls()
    {
        return response()->json(['data' => Poll::with('options')->get()]);
    }

    /**
     * Poll create: POST polls
     * {question, slug?, status?, ends_at?, ...any poll fillable incl. copy
     * overrides, options?: [{label, sort_order?, result_html?, image?, ...}]}
     */
    public function createPoll()
    {
        $data = request()->validate([
            'question' => 'required',
            'slug' => 'unique:polls,slug',
            'ends_at' => 'nullable|date',
            'options' => 'array',
            'options.*.label' => 'required',
        ]);

        $poll = Poll::create(array_merge(
            array_filter(request()->only((new Poll)->getFillable()), fn ($v) => $v !== null),
            [
                'question' => $data['question'],
                'slug' => $data['slug'] ?? \Illuminate\Support\Str::slug($data['question']),
                'status' => request()->input('status', 0),
            ],
        ));

        foreach (request()->input('options', []) as $i => $option) {
            $poll->options()->create(array_filter(
                ['poll_id' => $poll->id, 'label' => $option['label'], 'sort_order' => $option['sort_order'] ?? $i]
                + \Illuminate\Support\Arr::only($option, (new \Webkul\Poll\Models\PollOption)->getFillable()),
                fn ($v) => $v !== null
            ));
        }

        return response()->json(['data' => $poll->fresh('options')], 201);
    }

    /**
     * Poll update: PUT polls/{id} — same body as create, minus requireds.
     */
    public function updatePoll(int $id)
    {
        $poll = Poll::findOrFail($id);

        $data = request()->validate([
            'question' => 'string',
            'slug' => 'unique:polls,slug,'.$id,
            'ends_at' => 'nullable|date',
            'options' => 'array',
        ]);

        $poll->update(array_filter(
            request()->only($poll->getFillable()) + $data,
            fn ($v) => $v !== null
        ));

        foreach (request()->input('options', []) as $i => $option) {
            if (isset($option['id'])) {
                $poll->options()->where('id', $option['id'])->update(
                    \Illuminate\Support\Arr::only($option, (new \Webkul\Poll\Models\PollOption)->getFillable())
                );
            } else {
                $poll->options()->create(array_filter(
                    ['poll_id' => $poll->id, 'label' => $option['label'], 'sort_order' => $option['sort_order'] ?? $i]
                    + \Illuminate\Support\Arr::only($option, (new \Webkul\Poll\Models\PollOption)->getFillable()),
                    fn ($v) => $v !== null
                ));
            }
        }

        return response()->json(['data' => $poll->fresh('options')]);
    }

    /**
     * Image upload, multipart: POST polls/{id}/upload {slot, file}
     * slot: poll | option-{optionId}:{image|happy|sad}
     * e.g. slot=option-12:sad for option 12's sad face.
     * Stores on the public disk under poll/{id}/, sets the column.
     */
    public function uploadPollImage(int $id)
    {
        $poll = Poll::findOrFail($id);

        request()->validate([
            'file' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
            'slot' => ['required', 'regex:/^(poll|option-\d+:(image|happy|sad|win))$/'],
        ]);

        $slot = request()->input('slot');
        $ext = strtolower(request()->file('file')->getClientOriginalExtension() ?: 'png');

        if ($slot === 'poll') {
            $path = request()->file('file')->storeAs("poll/{$id}", "poll.{$ext}", 'public');
            $this->stripExifOrientation($path);
            $poll->update(['image' => $path]);
        } else {
            [$optionPart, $slotName] = explode(':', $slot);
            $optionId = substr($optionPart, strlen('option-'));

            // slot name → actual column (happy/sad/win are image_happy/image_sad/image_win)
            $column = in_array($slotName, ['happy', 'sad', 'win']) ? "image_{$slotName}" : 'image';

            $option = $poll->options()->findOrFail($optionId);

            $path = request()->file('file')->storeAs("poll/{$id}", "option-{$optionId}-{$slotName}.{$ext}", 'public');
            $this->stripExifOrientation($path);
            $option->update([$column => $path]);
        }

        return response()->json(['path' => $path]);
    }

    /**
     * Remove the APP1 Exif block from a stored JPEG. iPhone photos carry
     * EXIF orientation tags; sips (and the browser) then rotate the already
     * rotated pixels a second time. We bake orientation into the pixels
     * upstream, so the tag is only ever a lie — drop it.
     */
    private function stripExifOrientation(string $path): void
    {
        $disk = \Illuminate\Support\Facades\Storage::disk('public');

        if (! in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['jpg', 'jpeg'])) {
            return;
        }

        $data = $disk->get($path);

        $i = strpos($data, "Exif\x00\x00");

        if ($i === false || $i < 4) {
            return;
        }

        $segLen = unpack('n', substr($data, $i - 2, 2))[1];
        $data = substr($data, 0, $i - 4).substr($data, $i - 4 + 2 + $segLen);

        $disk->put($path, $data);
    }

    /**
     * Poll delete: DELETE polls/{id}
     */
    public function deletePoll(int $id)
    {
        Poll::findOrFail($id)->delete();

        return response()->json(['deleted' => $id]);
    }

    /**
     * Campaign list: GET campaigns
     */
    /**
     * Email template list with content (for basing new drafts on the
     * current design): GET templates
     */
    public function templates()
    {
        return response()->json(['data' => \Webkul\Marketing\Models\Template::query()
            ->get(['id', 'name', 'status', 'content'])]);
    }

    /**
     * Campaign status update: PUT campaigns/{id} {status}
     */
    public function updateCampaign(int $id)
    {
        $data = request()->validate(['status' => 'required|integer']);

        $campaign = Campaign::findOrFail($id);

        $campaign->update($data);

        return response()->json(['data' => ['id' => $campaign->id, 'name' => $campaign->name, 'status' => $campaign->status]]);
    }

    public function campaigns()
    {
        return response()->json(['data' => Campaign::with('email_template:id,name')->get()]);
    }

    /**
     * Create the full email-marketing stack in one call: POST campaigns/setup
     * {template: {name, subject?, content}, campaign: {name, subject?},
     *  event?: {name, date?} — defaults to dateless (always eligible),
     *  customer_group?: code — defaults to guest}
     * Template status = active, campaign status = 1, guest group, channel 1.
     * Afterwards POST campaigns/run sends it to every active subscriber.
     */
    public function setupCampaign()
    {
        $data = request()->validate([
            'template.name' => 'required',
            'template.subject' => 'string',
            'template.content' => 'required|string',
            'campaign.name' => 'required',
            'campaign.subject' => 'string',
            'event.name' => 'string',
            'event.date' => 'nullable|date',
            'customer_group' => 'string',
        ]);

        $template = \Webkul\Marketing\Models\Template::updateOrCreate(
            ['name' => $data['template']['name']],
            [
                'status' => 'active',
                'content' => $data['template']['content'],
            ]
        );

        $event = \Webkul\Marketing\Models\Event::updateOrCreate(
            ['name' => $data['event']['name'] ?? 'Newsletter Blast'],
            ['date' => $data['event']['date'] ?? null]
        );

        $group = \Webkul\Customer\Models\CustomerGroup::where('code', $data['customer_group'] ?? 'guest')->firstOrFail();

        $campaign = Campaign::updateOrCreate(
            ['name' => $data['campaign']['name']],
            [
                'subject' => $data['campaign']['subject'] ?? $data['template']['subject'] ?? $data['campaign']['name'],
                'status' => 1,
                'channel_id' => core()->getCurrentChannel()->id,
                'customer_group_id' => $group->id,
                'marketing_template_id' => $template->id,
                'spooling' => 0,
                'marketing_event_id' => $event->id,
                'filter_by_tags' => 0,
            ]
        );

        return response()->json([
            'template' => ['id' => $template->id, 'name' => $template->name],
            'event' => ['id' => $event->id],
            'campaign' => ['id' => $campaign->id, 'name' => $campaign->name],
        ], 201);
    }

    /**
     * Upload an image for newsletters/pages: POST media/upload (multipart)
     * {file, name?} — stored at storage/newsletter/{name or hash}.{ext},
     * returns the absolute URL to reference from email templates.
     */
    public function uploadMedia()
    {
        request()->validate([
            'file' => 'required|image|mimes:png,jpg,jpeg,webp|max:4096',
            'name' => 'string|regex:/^[a-z0-9-]+$/',
        ]);

        $file = request()->file('file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $name = request()->input('name') ?: sha1_file($file->getRealPath());

        $path = $file->storeAs('newsletter', "{$name}.{$ext}", 'public');
        $this->stripExifOrientation($path);

        return response()->json([
            'path' => $path,
            'url' => rtrim(config('app.url'), '/').'/storage/'.$path,
        ], 201);
    }

    /**
     * Send a test/campaign email right now: POST mail/send
     * {to, subject?, body?} — body defaults to the newsletter template.
     */
    public function sendMail()
    {
        $data = request()->validate([
            'to' => 'required|email',
            'subject' => 'string',
            'body' => 'string',
            'campaign' => 'integer',
        ]);

        if (isset($data['body'])) {
            Mail::html($data['body'], function ($message) use ($data) {
                $message->to($data['to'])->subject($data['subject'] ?? 'Small Plushies');
            });

            return response()->json(['sent' => true, 'to' => $data['to']]);
        }

        $campaign = isset($data['campaign'])
            ? Campaign::findOrFail($data['campaign'])
            : Campaign::where('status', 1)->firstOrFail();

        Mail::to($data['to'])->send(new NewsletterMail($data['to'], $campaign));

        return response()->json(['sent' => true, 'to' => $data['to'], 'campaign' => $campaign->name]);
    }

    /**
     * Run the campaign scheduler pass manually: POST campaigns/run
     */
    public function runCampaigns()
    {
        app(CampaignHelper::class)->process();

        return response()->json(['ran' => true]);
    }

    /**
     * Subscriber list: GET subscribers
     */
    public function subscribers()
    {
        return response()->json(['data' => SubscribersList::get()]);
    }

    /**
     * Customer list (emails for newsletter import): GET customers
     */
    public function customers()
    {
        return response()->json(['data' => \Webkul\Customer\Models\Customer::query()
            ->get(['id', 'first_name', 'last_name', 'email', 'subscribed_to_news_letter', 'status'])
        ]);
    }

    /**
     * Subscriber create/update: POST subscribers {email, is_subscribed?}
     * When the email belongs to an existing customer account, the subscriber
     * row is linked to it (customer_id).
     */
    public function createSubscriber()
    {
        $data = request()->validate([
            'email' => 'required|email',
            'is_subscribed' => 'boolean',
        ]);

        $email = strtolower($data['email']);

        $customer = \Webkul\Customer\Models\Customer::where('email', $email)->first();

        $subscriber = SubscribersList::updateOrCreate(
            ['email' => $email],
            [
                'is_subscribed' => $data['is_subscribed'] ?? 1,
                'token' => uniqid(),
                'channel_id' => core()->getCurrentChannel()->id,
                'customer_id' => $customer?->id,
            ]
        );

        return response()->json(['data' => $subscriber], 201);
    }

    /**
     * Subscriber delete: DELETE subscribers/{id}
     */
    public function deleteSubscriber(int $id)
    {
        SubscribersList::findOrFail($id)->delete();

        return response()->json(['deleted' => $id]);
    }

    /**
     * Shipment list, newest first: GET shipments?limit=
     */
    public function shipments()
    {
        return response()->json(['data' => \Webkul\Sales\Models\Shipment::query()
            ->with('order:id,increment_id,status,customer_email')
            ->orderByDesc('id')
            ->limit((int) request()->query('limit', 50))
            ->get(['id', 'order_id', 'track_number', 'carrier_title', 'total_qty', 'total_weight', 'inventory_source_name', 'email_sent', 'created_at'])]);
    }

    /**
     * Shipment detail: GET shipments/{id}
     */
    public function shipment(int $id)
    {
        return response()->json(['data' => $this->shipmentPayload(
            \Webkul\Sales\Models\Shipment::query()->findOrFail($id)
        )]);
    }

    /**
     * Is this tracking number already used: GET shipments/check/{trackNumber}
     */
    public function checkTrackNumber(string $trackNumber)
    {
        $shipment = \Webkul\Sales\Models\Shipment::query()
            ->where('track_number', $trackNumber)
            ->first();

        return response()->json([
            'track_number' => $trackNumber,
            'used' => $shipment !== null,
            'shipment' => $shipment ? $this->shipmentPayload($shipment) : null,
        ]);
    }

    /**
     * Full shipment payload shared by list/detail endpoints.
     */
    private function shipmentPayload($shipment)
    {
        return [
            'id' => $shipment->id,
            'track_number' => $shipment->track_number,
            'carrier_title' => $shipment->carrier_title,
            'total_qty' => $shipment->total_qty,
            'total_weight' => $shipment->total_weight,
            'inventory_source' => $shipment->inventory_source_name,
            'email_sent' => (bool) $shipment->email_sent,
            'created_at' => $shipment->created_at?->toDateTimeString(),
            'order' => $shipment->order->only(['id', 'increment_id', 'status', 'customer_email']),
            'shipping_address' => $shipment->address,
            'items' => $shipment->items->map(fn ($item) => [
                'sku' => $item->sku,
                'name' => $item->name,
                'qty' => $item->qty,
                'weight' => $item->weight,
                'type' => $item->type,
            ]),
        ];
    }

    /**
     * Order list: GET orders?status=&limit=
     */
    public function orders()
    {
        $query = Order::query()->with(['customer:id,first_name,last_name,email']);

        if ($status = request()->query('status')) {
            $query->where('status', $status);
        }

        return response()->json(['data' => $query
            ->orderByDesc('created_at')
            ->limit((int) request()->query('limit', 50))
            ->get(['id', 'increment_id', 'status', 'base_grand_total', 'grand_total', 'customer_id', 'customer_email', 'shipping_method', 'shipping_title', 'created_at']),
        ]);
    }

    /**
     * CMS page list: GET cms/pages
     */
    public function cmsPages()
    {
        return response()->json(['data' => \Webkul\CMS\Models\Page::with('translations')->get()]);
    }

    /**
     * CMS page detail: GET cms/pages/{urlKey}
     */
    public function cmsPage(string $urlKey)
    {
        $page = \Webkul\CMS\Models\PageTranslation::where('url_key', $urlKey)->firstOrFail();

        return response()->json(['data' => \Webkul\CMS\Models\Page::with('translations')->findOrFail($page->cms_page_id)]);
    }

    /**
     * CMS page update: PUT cms/pages/{urlKey}
     * {locale?, page_title?, html_content?, meta_title?, meta_description?, meta_keywords?}
     */
    public function updateCmsPage(string $urlKey)
    {
        $page = \Webkul\CMS\Models\PageTranslation::where('url_key', $urlKey)->firstOrFail();

        $data = request()->validate([
            'locale' => 'string',
            'page_title' => 'string',
            'html_content' => 'string',
            'meta_title' => 'string',
            'meta_description' => 'string',
            'meta_keywords' => 'string',
        ]);

        $locale = $data['locale'] ?? app()->getLocale();

        $translation = \Webkul\CMS\Models\PageTranslation::firstOrNew([
            'cms_page_id' => $page->cms_page_id,
            'locale' => $locale,
        ]);

        foreach (Arr::only($data, ['page_title', 'html_content', 'meta_title', 'meta_description', 'meta_keywords']) as $k => $v) {
            $translation->{$k} = $v;
        }

        $translation->save();

        Artisan::call('cache:clear');
        Artisan::call('responsecache:clear');

        return response()->json(['data' => $translation]);
    }

    /**
     * Home page contents (theme customizations): GET themes
     */
    public function themes()
    {
        return response()->json(['data' => \Webkul\Theme\Models\ThemeCustomization::orderBy('sort_order')->get()]);
    }

    /**
     * Theme customization create: POST themes
     * {type, name, sort_order?, status?, channel_id?, theme_code?, options}
     */
    public function createTheme()
    {
        $data = request()->validate([
            'type' => ['required', 'in:product_carousel,category_carousel,image_carousel,footer_links,static_content,services_content'],
            'name' => 'required|string',
            'sort_order' => 'integer',
            'status' => 'integer',
            'channel_id' => 'integer',
            'theme_code' => 'string',
            'options' => 'required|array',
        ]);

        $theme = new \Webkul\Theme\Models\ThemeCustomization([
            'type' => $data['type'],
            'name' => $data['name'],
            'sort_order' => $data['sort_order'] ?? 99,
            'status' => $data['status'] ?? 1,
            'channel_id' => $data['channel_id'] ?? core()->getCurrentChannel()->id,
            'theme_code' => $data['theme_code'] ?? core()->getCurrentChannel()->theme,
            'options' => $data['options'],
        ]);

        $theme->save();

        Artisan::call('cache:clear');
        Artisan::call('responsecache:clear');

        return response()->json(['data' => $theme->fresh()], 201);
    }

    /**
     * Theme customization update: PUT themes/{id}
     * {name?, sort_order?, status?, options?} — options is the per-type
     * payload (static_content html, carousel product/category ids, ...).
     */
    public function updateTheme(int $id)
    {
        $theme = \Webkul\Theme\Models\ThemeCustomization::findOrFail($id);

        $data = request()->validate([
            'name' => 'string',
            'sort_order' => 'integer',
            'status' => 'integer',
            'options' => 'array',
        ]);

        foreach (Arr::only($data, ['sort_order', 'status']) as $k => $v) {
            $theme->{$k} = $v;
        }

        if (isset($data['options'])) {
            $theme->options = $data['options'];
        }

        if (isset($data['name'])) {
            $theme->name = $data['name'];
        }

        $theme->save();

        Artisan::call('cache:clear');
        Artisan::call('responsecache:clear');

        return response()->json(['data' => $theme->fresh()]);
    }

    /**
     * Poll intel: GET polls/{id}/votes — who's leading, the full voter
     * list with double-count flags and current newsletter status.
     */
    public function pollVotes(int $id)
    {
        $poll = Poll::with('options')->findOrFail($id);

        $votes = $poll->votes()->orderBy('created_at')->get(['email', 'poll_option_id', 'weight', 'created_at']);

        $subscribed = SubscribersList::query()
            ->whereIn('email', $votes->pluck('email')->unique())
            ->where('is_subscribed', 1)
            ->pluck('email')
            ->flip();

        $voters = $votes->map(fn ($vote) => [
            'email' => $vote->email,
            'option_id' => $vote->poll_option_id,
            'weight' => (int) $vote->weight,
            'double' => (int) $vote->weight === 2,
            'subscribed_now' => $subscribed->has($vote->email),
            'voted_at' => $vote->created_at?->toDateTimeString(),
        ]);

        $options = $poll->options->map(function ($option) use ($votes) {
            $optionVotes = $votes->where('poll_option_id', $option->id);
            $weighted = $optionVotes->sum('weight');

            return [
                'id' => $option->id,
                'label' => $option->label,
                'raw_votes' => $optionVotes->count(),
                'weighted_votes' => (int) $weighted,
            ];
        });

        $totalWeighted = $options->sum('weighted_votes') ?: 1;

        $options = $options->map(fn ($o) => $o + ['percentage' => round($o['weighted_votes'] / $totalWeighted * 100, 1)]);

        return response()->json([
            'poll' => [
                'id' => $poll->id,
                'question' => $poll->question,
                'slug' => $poll->slug,
                'status' => $poll->status,
                'ends_at' => $poll->ends_at?->toDateTimeString(),
                'ended' => $poll->ends_at !== null && now()->greaterThan($poll->ends_at),
            ],
            'options' => $options->all(),
            'leader' => $options->sortByDesc('weighted_votes')->first()['label'] ?? null,
            'total_votes' => $votes->count(),
            'total_weighted' => $totalWeighted === 1 && $options->sum('weighted_votes') === 0 ? 0 : $options->sum('weighted_votes'),
            'voters' => $voters->all(),
        ]);
    }

    /**
     * Order detail (by id or increment_id) with items + addresses,
     * everything a shipping label needs: GET orders/{id}
     */
    public function order(int $id)
    {
        $order = Order::query()
            ->when(is_numeric($id), fn ($q) => $q->where('id', $id)->orWhere('increment_id', $id))
            ->with([
                'items:id,order_id,sku,name,qty_ordered,qty_shipped,weight,price,base_price,total,base_total,type,product_id,additional',
                'addresses',
                'customer:id,first_name,last_name,email',
            ])
            ->firstOrFail();

        return response()->json(['data' => $order->only([
            'id', 'increment_id', 'status', 'grand_total', 'base_grand_total',
            'shipping_method', 'shipping_title', 'shipping_amount',
            'order_currency_code', 'base_currency_code', 'customer_email', 'created_at',
        ]) + [
            'customer' => $order->customer,
            'shipping_address' => $order->shipping_address,
            'billing_address' => $order->billing_address,
            'items' => $order->items->map(fn ($item) => [
                'sku' => $item->sku,
                'name' => $item->name,
                'qty' => $item->qty_ordered,
                'price' => $item->price,
                'qty_shipped' => $item->qty_shipped,
                'weight' => $item->weight,
                'type' => $item->type,
                'options' => is_array($item->additional) ? ($item->additional['attributes'] ?? null) : null,
            ]),
        ]]);
    }

    /**
     * Track number of the most recent shipment (S10 successor fodder):
     * GET shipments/last → {data: "LB000660082IT" | null}
     */
    public function lastShipment()
    {
        $track = Shipment::query()
            ->whereNotNull('track_number')
            ->where('track_number', '!=', '')
            ->orderByDesc('id')
            ->value('track_number');

        return response()->json(['data' => $track]);
    }
}
