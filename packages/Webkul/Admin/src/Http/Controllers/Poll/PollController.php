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
            ['question', 'description', 'slug', 'status', 'ends_at', 'countdown_label', 'poll_ended'],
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
            'countdown_label' => 'nullable|string|max:255',
            'poll_ended' => 'nullable|string|max:1000',
            'options' => [
                'required',
                'array',
                function ($attribute, $value, $fail) {
                    if (count(array_filter(array_map('trim', (array) $value))) < 2) {
                        $fail(trans('poll::app.admin.polls.options-min'));
                    }
                },
            ],
            'options.*' => 'nullable|string|max:255',
            ...collect(Poll::COPY_COLUMNS)->mapWithKeys(fn ($column) => [$column => 'nullable|string|max:1000'])->all(),
        ];
    }

    /**
     * Sync the poll options from the submitted labels.
     * Existing options (matched by label) keep their id, so votes survive edits.
     */
    private function syncOptions($poll): void
    {
        $labels = collect(request()->input('options'))
            ->map(fn ($label) => trim($label))
            ->filter()
            ->values();

        $existing = $poll->options->keyBy('label');

        $poll->options()->whereNotIn('label', $labels)->delete();

        $labels->each(function ($label, $index) use ($poll, $existing) {
            $option = $existing->get($label);

            $option
                ? $option->update(['sort_order' => $index])
                : $poll->options()->create(['label' => $label, 'sort_order' => $index]);
        });
    }
}
