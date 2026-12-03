<x-admin::layouts>
    <x-slot:title>
        @lang('poll::app.admin.polls.create.title')
    </x-slot:title>

    <x-admin::form :action="route('admin.polls.store')" enctype="multipart/form-data">
        <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
            <p class="text-xl font-bold text-gray-800 dark:text-white">
                @lang('poll::app.admin.polls.create.title')
            </p>

            <div class="flex items-center gap-x-2.5">
                <a
                    href="{{ route('admin.polls.index') }}"
                    class="transparent-button hover:bg-gray-200 dark:text-white dark:hover:bg-gray-800"
                >
                    @lang('admin::app.account.edit.back-btn')
                </a>

                <button
                    type="submit"
                    class="primary-button"
                >
                    @lang('poll::app.admin.polls.save-btn')
                </button>
            </div>
        </div>

        <x-admin::tabs>
            <x-admin::tabs.item title="General">
                <div class="box-shadow mt-3.5 rounded bg-white p-4 dark:bg-gray-900">
                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label class="required">
                            @lang('poll::app.admin.polls.question')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="text"
                            name="question"
                            rules="required"
                            :value="old('question')"
                            :label="trans('poll::app.admin.polls.question')"
                            :placeholder="trans('poll::app.admin.polls.question')"
                        />

                        <x-admin::form.control-group.error control-name="question" />
                    </x-admin::form.control-group>

                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label>
                            @lang('poll::app.admin.polls.description')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="textarea"
                            name="description"
                            :rows="3"
                            :value="old('description')"
                            :label="trans('poll::app.admin.polls.description')"
                        />

                        <x-admin::form.control-group.error control-name="description" />
                    </x-admin::form.control-group>

                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label class="required">
                            @lang('poll::app.admin.polls.slug')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="text"
                            name="slug"
                            rules="required"
                            :value="old('slug')"
                            :label="trans('poll::app.admin.polls.slug')"
                            :placeholder="trans('poll::app.admin.polls.slug')"
                        />

                        <x-admin::form.control-group.error control-name="slug" />
                    </x-admin::form.control-group>

                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label>
                            @lang('poll::app.admin.polls.ends-at')
                        </x-admin::form.control-group.label>

                        <x-admin::flat-picker.date class="!w-full" ::allow-input="true">
                            <input
                                type="datetime"
                                name="ends_at"
                                value="{{ old('ends_at') }}"
                                autocomplete="off"
                                placeholder="YYYY-MM-DD HH:MM (optional)"
                            />
                        </x-admin::flat-picker.date>

                        <x-admin::form.control-group.error control-name="ends_at" />
                    </x-admin::form.control-group>

                    <x-admin::form.control-group class="!mb-0">
                        <x-admin::form.control-group.label>
                            @lang('poll::app.admin.polls.status')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="switch"
                            name="status"
                            value="1"
                            :label="trans('poll::app.admin.polls.status')"
                            :checked="(bool) old('status', true)"
                        />
                    </x-admin::form.control-group>
                </div>
            </x-admin::tabs.item>

            <x-admin::tabs.item title="Options">
                <div class="box-shadow mt-3.5 rounded bg-white p-4 dark:bg-gray-900">
                    <x-admin::form.control-group class="!mb-0">
                        <x-admin::form.control-group.label class="required">
                            @lang('poll::app.admin.polls.options-hint')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="textarea"
                            name="options[]"
                            :rows="2"
                            :value="old('options.0')"
                            :label="trans('poll::app.admin.polls.options')"
                        />

                        @for ($i = 1; $i < 6; $i++)
                            <x-admin::form.control-group.control
                                type="text"
                                name="options[]"
                                class="mt-2"
                                :value="old('options.' . $i)"
                                :label="trans('poll::app.admin.polls.options')"
                            />
                        @endfor

                        <x-admin::form.control-group.error control-name="options.0" />
                        <x-admin::form.control-group.error control-name="options.1" />
                    </x-admin::form.control-group>
                </div>
            </x-admin::tabs.item>

            <x-admin::tabs.item title="Media">
                <div class="box-shadow mt-3.5 rounded bg-white p-4 dark:bg-gray-900">
                    <p class="mb-1 text-base font-semibold text-gray-800 dark:text-white">
                        Poll image
                    </p>

                    <p class="mb-4 text-xs text-gray-500">
                        Shown on the voting page between the countdown and the verification panel.
                    </p>

                    <x-admin::media.images name="image" />
                </div>
            </x-admin::tabs.item>

            <x-admin::tabs.item title="Copy">
                @include('admin::poll.copy-fields', ['poll' => null])
            </x-admin::tabs.item>
        </x-admin::tabs>
    </x-admin::form>
</x-admin::layouts>
