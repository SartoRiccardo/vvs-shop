@php
    $optionImages = [
        'image' => 'Image',
        'image_happy' => 'Happy image',
        'image_sad' => 'Sad image',
        'image_win' => 'Voted image',
    ];

    // Weighted votes per option, so admins can see the current standing
    // (even while the poll is running — results stay hidden from voters).
    $voteSums = $poll->exists
        ? \Webkul\Poll\Models\PollVote::query()
            ->selectRaw('poll_option_id, SUM(weight) as total')
            ->whereIn('poll_option_id', $poll->options->pluck('id'))
            ->groupBy('poll_option_id')
            ->pluck('total', 'poll_option_id')
        : collect();

    $maxVotes = $voteSums->max();
@endphp

{{-- One panel per existing option --}}
@foreach ($poll->options as $option)
    <div
        class="option-panel box-shadow rounded bg-white p-4 dark:bg-gray-900"
        data-option-id="{{ $option->id }}"
    >
        <div class="mb-3 flex items-center justify-between">
            <p class="flex items-center gap-2 font-semibold text-gray-800 dark:text-white">
                {{ $option->label }}

                @if (($voteSums[$option->id] ?? 0) == $maxVotes && $maxVotes > 0)
                    <span class="rounded-full bg-blue-600 px-2 py-0.5 text-xs font-bold uppercase tracking-wide text-white">
                        Leading
                    </span>
                @endif
            </p>

            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-500">
                    {{ $voteSums[$option->id] ?? 0 }} {{ trans('poll::app.admin.polls.datagrid.votes') }}
                </span>

            <label class="flex cursor-pointer items-center gap-2 text-sm text-red-600">
                <input
                    type="checkbox"
                    name="remove[{{ $option->id }}]"
                    value="1"
                    class="rounded border-gray-300"
                />

                Remove
            </label>
            </div>
        </div>

        <x-admin::form.control-group>
            <x-admin::form.control-group.label class="required">
                Label
            </x-admin::form.control-group.label>

            <input
                type="text"
                name="options[{{ $option->id }}][label]"
                value="{{ old('options.'.$option->id.'.label', $option->label) }}"
                class="w-full rounded-md border px-3 py-2.5 text-sm text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
            />

            <x-admin::form.control-group.error control-name="options.{{ $option->id }}.label" />
        </x-admin::form.control-group>

        <x-admin::form.control-group>
            <x-admin::form.control-group.label>
                Result HTML (shown after voting)
            </x-admin::form.control-group.label>

            <textarea
                name="options[{{ $option->id }}][result_html]"
                rows="2"
                class="w-full rounded-md border px-3 py-2.5 text-sm text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
            >{{ old('options.'.$option->id.'.result_html', $option->result_html) }}</textarea>
        </x-admin::form.control-group>

        <div class="grid grid-cols-3 gap-3">
            @foreach ($optionImages as $field => $label)
                <div>
                    <p class="mb-1 text-xs font-medium text-gray-500">{{ $label }}</p>

                    @if ($option->{$field})
                        <img
                            src="{{ asset('storage/'.$option->{$field}) }}"
                            class="mb-1 h-[80px] w-full rounded object-cover"
                            alt=""
                        />
                    @endif

                    <label class="block cursor-pointer rounded border border-dashed border-blue-300 px-2 py-2 text-center text-xs text-gray-500 transition-all hover:border-blue-600">
                        Choose file

                        <input
                            type="file"
                            name="options[{{ $option->id }}][{{ $field }}]"
                            accept="image/*"
                            class="hidden"
                        />
                    </label>
                </div>
            @endforeach
        </div>
    </div>
@endforeach

{{-- Template for new options (cloned by JS) --}}
<template id="new-option-template">
    <div class="option-panel box-shadow rounded bg-white p-4 dark:bg-gray-900">
        <div class="mb-3 flex items-center justify-between">
            <p class="font-semibold text-gray-800 dark:text-white">
                New option
            </p>

            <button
                type="button"
                class="text-sm text-red-600"
                onclick="this.closest('.option-panel').remove()"
            >
                Remove
            </button>
        </div>

        <x-admin::form.control-group>
            <x-admin::form.control-group.label class="required">
                Label
            </x-admin::form.control-group.label>

            <input
                type="text"
                name="options[__NEW__][label]"
                class="w-full rounded-md border px-3 py-2.5 text-sm text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
            />
        </x-admin::form.control-group>

        <x-admin::form.control-group>
            <x-admin::form.control-group.label>
                Result HTML (shown after voting)
            </x-admin::form.control-group.label>

            <textarea
                name="options[__NEW__][result_html]"
                rows="2"
                class="w-full rounded-md border px-3 py-2.5 text-sm text-gray-600 transition-all hover:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
            ></textarea>
        </x-admin::form.control-group>

        <div class="grid grid-cols-3 gap-3">
            @foreach ($optionImages as $field => $label)
                <div>
                    <p class="mb-1 text-xs font-medium text-gray-500">{{ $label }}</p>

                    <label class="block cursor-pointer rounded border border-dashed border-blue-300 px-2 py-2 text-center text-xs text-gray-500 transition-all hover:border-blue-600">
                        Choose file

                        <input
                            type="file"
                            name="options[__NEW__][{{ $field }}]"
                            accept="image/*"
                            class="hidden"
                        />
                    </label>
                </div>
            @endforeach
        </div>
    </div>
</template>

<button
    type="button"
    id="add-option"
    class="mt-3 rounded border border-dashed border-blue-300 px-4 py-2 text-sm text-blue-600 transition-all hover:border-blue-600"
>
    + Add option
</button>

@pushOnce('scripts')
    <script type="module">
        let newOptionIndex = 0;

        document.getElementById('add-option')?.addEventListener('click', () => {
            const template = document.getElementById('new-option-template');
            const panel = template.content.firstElementChild.cloneNode(true);

            panel.innerHTML = panel.innerHTML.replaceAll('__NEW__', 'new' + (++newOptionIndex));

            document.getElementById('add-option').before(panel);
        });
    </script>
@endPushOnce
