<?php

namespace Webkul\Admin\Http\Controllers\Poll;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Webkul\Admin\DataGrids\Poll\PollDataGrid;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Admin\Http\Requests\MassDestroyRequest;
use Webkul\Poll\Models\Poll;
use Webkul\Poll\Repositories\PollRepository;

class PollController extends Controller
{
    /**
     * Create a controller instance.
     */
    public function __construct(protected PollRepository $pollRepository) {}

    /**
     * Display a listing of the polls.
     */
    public function index()
    {
        if (request()->ajax()) {
            return datagrid(PollDataGrid::class)->process();
        }

        return view('admin::poll.index');
    }

    /**
     * Show the form for creating a new poll.
     */
    public function create()
    {
        return view('admin::poll.create');
    }

    /**
     * Store a newly created poll.
     */
    public function store()
    {
        $this->validate(request(), $this->rules());

        $poll = $this->pollRepository->create($this->pollData());

        $this->uploadImage($poll);

        $this->syncOptions($poll);

        session()->flash('success', trans('poll::app.admin.polls.created'));

        return redirect()->route('admin.polls.index');
    }

    /**
     * Show the form for editing the poll.
     */
    public function edit(int $id)
    {
        $poll = $this->pollRepository->findOrFail($id);

        return view('admin::poll.edit', compact('poll'));
    }

    /**
     * Update the specified poll.
     */
    public function update(int $id)
    {
        $poll = $this->pollRepository->findOrFail($id);

        $this->validate(request(), $this->rules($id));

        $this->pollRepository->update($this->pollData(), $id);

        $this->uploadImage($this->pollRepository->findOrFail($id));

        $this->syncOptions($poll);

        session()->flash('success', trans('poll::app.admin.polls.updated'));

        return redirect()->route('admin.polls.index');
    }

    /**
     * Remove the specified poll.
     */
    public function delete(int $id): JsonResponse
    {
        try {
            $this->pollRepository->delete($id);

            return new JsonResponse(['message' => trans('poll::app.admin.polls.deleted')]);
        } catch (\Exception $e) {
            return new JsonResponse(['message' => trans('admin::app.response.delete-failed', ['name' => 'Poll'])], 500);
        }
    }

    /**
     * Remove the specified polls in bulk.
     */
    public function massDelete(MassDestroyRequest $massDestroyRequest): JsonResponse
    {
        foreach ($massDestroyRequest->input('indices') as $id) {
            $this->pollRepository->delete($id);
        }

        return new JsonResponse(['message' => trans('admin::app.response.delete-success', ['name' => 'Polls'])]);
    }

    /**
     * Store the uploaded poll image (converted to webp), mirroring the
     * category repository's image handling.
     */
    private function uploadImage(Poll $poll, string $type = 'image'): void
    {
        if (! request()->hasFile($type.'.0')) {
            return;
        }

        if ($poll->{$type}) {
            Storage::delete($poll->{$type});
        }

        $encoded = image_manager()->read(request()->file($type.'.0'))->encodeByExtension('webp');

        $poll->{$type} = 'poll/'.$poll->id.'/'.Str::random(40).'.webp';

        Storage::put($poll->{$type}, (string) $encoded);

        $poll->save();
    }

    /**
     * Persisted poll data: base fields + every copy column.
     */
    private function pollData(): array
    {
        return request()->only(array_merge(
            ['question', 'description', 'slug', 'status', 'ends_at', 'hide_from_seo', 'countdown_label', 'poll_ended'],
            Poll::COPY_COLUMNS,
        ));
    }

    /**
     * Validation rules.
     */
    private function rules(?int $id = null): array
    {
        return [
            'question' => 'required',
            'description' => 'nullable|string|max:1000',
            'slug' => ['required', 'unique:polls,slug'.($id ? ",$id" : ''), 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'status' => 'sometimes|boolean',
            'ends_at' => 'nullable|date',
            'hide_from_seo' => 'sometimes|boolean',
            'countdown_label' => 'nullable|string|max:255',
            'poll_ended' => 'nullable|string|max:1000',
            'options' => [
                'required',
                'array',
                function ($attribute, $value, $fail) {
                    $labels = collect($value ?? [])
                        ->filter(fn ($option) => is_array($option))
                        ->pluck('label')
                        ->filter(fn ($label) => trim((string) $label) !== '');

                    if ($labels->count() < 2) {
                        $fail(trans('poll::app.admin.polls.options-min'));
                    }
                },
            ],
            'options.*.label' => 'nullable|string|max:255',
            'options.*.result_html' => 'nullable|string',
            ...collect(Poll::COPY_COLUMNS)->mapWithKeys(fn ($column) => [$column => 'nullable|string|max:1000'])->all(),
        ];
    }

    /**
     * Sync the poll options from the per-option panels. Panels carry their
     * database id (existing options) or a "new…" prefix (created ones);
     * checked remove boxes delete the option (its votes cascade with it).
     */
    private function syncOptions($poll): void
    {
        $submitted = request()->input('options', []);

        $keptIds = [];

        foreach ($submitted as $key => $data) {
            if (! is_array($data)) {
                continue;
            }

            $isNew = str_starts_with($key, 'new');
            $label = trim($data['label'] ?? '');

            if (! $isNew) {
                $option = $poll->options->firstWhere('id', (int) $key);

                if (! $option) {
                    continue;
                }

                if (request()->boolean("remove.$key")) {
                    $option->delete();

                    continue;
                }

                if (! $label) {
                    continue;
                }

                $option->update([
                    'label' => $label,
                    'result_html' => $data['result_html'] ?? null,
                ]);
            } else {
                if (! $label) {
                    continue;
                }

                $option = $poll->options()->create([
                    'label' => $label,
                    'result_html' => $data['result_html'] ?? null,
                    'sort_order' => $poll->options()->count(),
                ]);
            }

            foreach (['image', 'image_happy', 'image_sad', 'image_win'] as $field) {
                $this->uploadOptionImage($option, $key, $field);
            }

            $keptIds[] = $option->id;
        }

        // drop options that were removed from the submission entirely
        $poll->options()->whereNotIn('id', $keptIds)->delete();
    }

    /**
     * Store an uploaded asset for an option (converted to webp), replacing
     * the previous file. Mirrors the category image handling.
     */
    private function uploadOptionImage($option, string $key, string $field): void
    {
        $fileKey = "options.$key.$field";

        if (! request()->hasFile($fileKey)) {
            return;
        }

        if ($option->{$field}) {
            Storage::delete($option->{$field});
        }

        $encoded = image_manager()->read(request()->file($fileKey))->encodeByExtension('webp');

        $option->{$field} = 'poll/'.$option->poll_id.'/'.$option->id.'/'.$field.'-'.Str::random(24).'.webp';

        Storage::put($option->{$field}, (string) $encoded);

        $option->save();
    }
}
