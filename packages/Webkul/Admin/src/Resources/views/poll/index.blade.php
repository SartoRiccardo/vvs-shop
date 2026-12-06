<x-admin::layouts>
    <x-slot:title>
        @lang('poll::app.admin.polls.index.title')
    </x-slot>

    <div class="flex items-center justify-between">
        <p class="text-xl font-bold text-gray-800 dark:text-white">
            @lang('poll::app.admin.polls.index.title')
        </p>

        <div class="flex items-center gap-x-2.5">
            @if (bouncer()->hasPermission('polls.create'))
                <a
                    href="{{ route('admin.polls.create') }}"
                    class="primary-button"
                >
                    @lang('poll::app.admin.polls.index.create-btn')
                </a>
            @endif
        </div>
    </div>

    <x-admin::datagrid :src="route('admin.polls.index')" />
</x-admin::layouts>
