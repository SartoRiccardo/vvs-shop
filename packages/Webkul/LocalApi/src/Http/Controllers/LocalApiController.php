<?php

namespace Webkul\LocalApi\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Webkul\Core\Models\CoreConfig;
use Webkul\Core\Models\SubscribersList;
use Webkul\Marketing\Helpers\Campaign as CampaignHelper;
use Webkul\Marketing\Mail\NewsletterMail;
use Webkul\Marketing\Models\Campaign;
use Webkul\Poll\Models\Poll;
use Webkul\Sales\Models\Order;

/**
 * Local-only admin API, bearer-token guarded (LOCAL_API_TOKEN in .env).
 * The machine this serves on must not expose it publicly; the token has
 * full admin power (config writes, cache clears).
 */
class LocalApiController extends BaseController
{
    /**
     * Bearer token check, shared by every route. Constant-time compare so
     * token bytes can't be timing-leaked. Fail closed: an unset/weak token
     * authorizes nothing (the provider doesn't even register routes then).
     */
    private function authorizeToken(): ?JsonResponse
    {
        $expected = env('LOCAL_API_TOKEN');

        if (! $expected || strlen($expected) < 32) {
            return response()->json(['error' => 'unauthorized'], 401);
        }

        if (! hash_equals($expected, (string) request()->bearerToken())) {
            return response()->json(['error' => 'unauthorized'], 401);
        }

        return null;
    }

    /**
     * Core config read: GET config/{key}
     */
    public function getConfig(string $key)
    {
        if ($resp = $this->authorizeToken()) {
            return $resp;
        }

        return response()->json(['key' => $key, 'value' => core()->getConfigData($key)]);
    }

    /**
     * Core config write, single or bulk: POST config
     * {key, value} or {configs: {key: value, ...}}
     */
    public function setConfig()
    {
        if ($resp = $this->authorizeToken()) {
            return $resp;
        }

        $configs = request()->input('configs', []);

        if ($key = request()->input('key')) {
            $configs[$key] = request()->input('value');
        }

        if (empty($configs)) {
            return response()->json(['error' => 'no config given'], 422);
        }

        foreach ($configs as $key => $value) {
            CoreConfig::updateOrCreate(['code' => $key], ['value' => $value]);
        }

        Artisan::call('cache:clear');

        return response()->json(['saved' => array_keys($configs)]);
    }

    /**
     * Cache clears: POST cache/clear {what: all|response|config|view|...}
     */
    public function clearCache()
    {
        if ($resp = $this->authorizeToken()) {
            return $resp;
        }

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
        if ($resp = $this->authorizeToken()) {
            return $resp;
        }

        return response()->json(['data' => Poll::with('options')->get()]);
    }

    /**
     * Poll create: POST polls
     * {question, slug?, status?, options?: [{label, sort_order?}]}
     */
    public function createPoll()
    {
        if ($resp = $this->authorizeToken()) {
            return $resp;
        }

        $data = request()->validate([
            'question' => 'required',
            'slug' => 'unique:polls,slug',
            'status' => 'boolean',
            'options' => 'array',
            'options.*.label' => 'required',
        ]);

        $poll = Poll::create([
            'question' => $data['question'],
            'slug' => $data['slug'] ?? str_slug($data['question']),
            'status' => $data['status'] ?? 0,
        ]);

        foreach ($data['options'] ?? [] as $i => $option) {
            $poll->options()->create(['label' => $option['label'], 'sort_order' => $option['sort_order'] ?? $i]);
        }

        return response()->json(['data' => $poll->fresh('options')], 201);
    }

    /**
     * Poll update: PUT polls/{id}
     */
    public function updatePoll(int $id)
    {
        if ($resp = $this->authorizeToken()) {
            return $resp;
        }

        $poll = Poll::findOrFail($id);

        $data = request()->validate([
            'question' => 'string',
            'slug' => 'unique:polls,slug,'.$id,
            'status' => 'boolean',
            'ends_at' => 'nullable|date',
            'options' => 'array',
        ]);

        $poll->update($data);

        foreach (request()->input('options', []) as $i => $option) {
            if (isset($option['id'])) {
                $poll->options()->where('id', $option['id'])->update($option);
            } else {
                $poll->options()->create(['label' => $option['label'], 'sort_order' => $option['sort_order'] ?? $i]);
            }
        }

        return response()->json(['data' => $poll->fresh('options')]);
    }

    /**
     * Poll delete: DELETE polls/{id}
     */
    public function deletePoll(int $id)
    {
        if ($resp = $this->authorizeToken()) {
            return $resp;
        }

        Poll::findOrFail($id)->delete();

        return response()->json(['deleted' => $id]);
    }

    /**
     * Campaign list: GET campaigns
     */
    public function campaigns()
    {
        if ($resp = $this->authorizeToken()) {
            return $resp;
        }

        return response()->json(['data' => Campaign::with('email_template:id,name')->get()]);
    }

    /**
     * Send a test/campaign email right now: POST mail/send
     * {to, subject?, body?} — body defaults to the newsletter template.
     */
    public function sendMail()
    {
        if ($resp = $this->authorizeToken()) {
            return $resp;
        }

        $data = request()->validate([
            'to' => 'required|email',
            'subject' => 'string',
            'body' => 'string',
        ]);

        if (isset($data['body'])) {
            Mail::html($data['body'], function ($message) use ($data) {
                $message->to($data['to'])->subject($data['subject'] ?? 'Small Plushies');
            });

            return response()->json(['sent' => true, 'to' => $data['to']]);
        }

        $campaign = Campaign::where('status', 1)->firstOrFail();

        Mail::to($data['to'])->send(new NewsletterMail($data['to'], $campaign));

        return response()->json(['sent' => true, 'to' => $data['to'], 'campaign' => $campaign->name]);
    }

    /**
     * Run the campaign scheduler pass manually: POST campaigns/run
     */
    public function runCampaigns()
    {
        if ($resp = $this->authorizeToken()) {
            return $resp;
        }

        app(CampaignHelper::class)->process();

        return response()->json(['ran' => true]);
    }

    /**
     * Subscriber list: GET subscribers
     */
    public function subscribers()
    {
        if ($resp = $this->authorizeToken()) {
            return $resp;
        }

        return response()->json(['data' => SubscribersList::get()]);
    }

    /**
     * Subscriber create/update: POST subscribers {email, is_subscribed?}
     */
    public function createSubscriber()
    {
        if ($resp = $this->authorizeToken()) {
            return $resp;
        }

        $data = request()->validate([
            'email' => 'required|email',
            'is_subscribed' => 'boolean',
        ]);

        $subscriber = SubscribersList::updateOrCreate(
            ['email' => strtolower($data['email'])],
            [
                'is_subscribed' => $data['is_subscribed'] ?? 1,
                'token' => uniqid(),
                'channel_id' => core()->getCurrentChannel()->id,
            ]
        );

        return response()->json(['data' => $subscriber], 201);
    }

    /**
     * Subscriber delete: DELETE subscribers/{id}
     */
    public function deleteSubscriber(int $id)
    {
        if ($resp = $this->authorizeToken()) {
            return $resp;
        }

        SubscribersList::findOrFail($id)->delete();

        return response()->json(['deleted' => $id]);
    }

    /**
     * Order list: GET orders?status=&limit=
     */
    public function orders()
    {
        if ($resp = $this->authorizeToken()) {
            return $resp;
        }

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
     * Order detail (by id or increment_id) with items + addresses,
     * everything a shipping label needs: GET orders/{id}
     */
    public function order(int $id)
    {
        if ($resp = $this->authorizeToken()) {
            return $resp;
        }

        $order = Order::query()
            ->when(is_numeric($id), fn ($q) => $q->where('id', $id)->orWhere('increment_id', $id))
            ->with([
                'items:id,order_id,sku,name,qty_ordered,qty_shipped,weight,total,base_total,type,product_id,additional',
                'billing_address',
                'shipping_address',
                'customer:id,first_name,last_name,email',
            ])
            ->firstOrFail();

        return response()->json(['data' => $order->only([
            'id', 'increment_id', 'status', 'grand_total', 'base_grand_total',
            'shipping_method', 'shipping_title', 'shipping_amount',
            'customer_email', 'created_at',
        ]) + [
            'customer' => $order->customer,
            'shipping_address' => $order->shipping_address,
            'billing_address' => $order->billing_address,
            'items' => $order->items->map(fn ($item) => [
                'sku' => $item->sku,
                'name' => $item->name,
                'qty' => $item->qty_ordered,
                'qty_shipped' => $item->qty_shipped,
                'weight' => $item->weight,
                'type' => $item->type,
                'options' => $item->additional?->attributes ?? null,
            ]),
        ]]);
    }
}
