<!-- Page Layout -->
<x-shop::layouts>
    <!-- Page Title -->
    <x-slot:title>
        {{ $poll->question }}
    </x-slot>

    <div class="container mt-8 px-[60px] max-lg:px-8">
            <!-- Question -->
            <h1>
                {{ $poll->question }}
            </h1>

            @if ($voted)
                <!-- Results -->
                <p class="mb-4 text-base font-medium text-green-600">
                    @lang('poll::app.shop.poll.vote-registered')
                </p>

                <div class="flex max-w-[560px] flex-col gap-4">
                    @foreach ($results as $option)
                        <div>
                            <div class="mb-1 flex justify-between text-sm text-gray-600">
                                <span>{{ $option->label }}</span>

                                <span>{{ $option->percentage }}% ({{ $option->votes }})</span>
                            </div>

                            <div class="h-2 w-full overflow-hidden rounded-full bg-gray-200">
                                <div
                                    class="h-full rounded-full bg-navyBlue"
                                    style="width: {{ $option->percentage }}%"
                                >
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @elseif ($voterEmail)
                <!-- Verified: vote form -->
                <p class="mb-4 max-w-[560px] text-sm text-gray-600">
                    @lang('poll::app.shop.poll.voting-as')

                    <span class="font-medium text-navyBlue">{{ $voterEmail }}</span>

                    <a
                        href="{{ route('shop.poll.view', $poll->slug) }}?forget=1"
                        class="text-sm text-gray-400 underline"
                    >
                        @lang('poll::app.shop.poll.not-you')
                    </a>
                </p>

                <x-shop::form
                    :action="route('shop.poll.vote', $poll->slug)"
                    method="POST"
                >
                    <div class="mb-6 flex max-w-[560px] flex-col gap-3">
                        @foreach ($poll->options as $option)
                            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-gray-200 px-5 py-3.5 text-base text-gray-600 transition-all hover:border-navyBlue has-[:checked]:border-navyBlue has-[:checked]:bg-navyBlue/5">
                                <input
                                    type="radio"
                                    name="option_id"
                                    value="{{ $option->id }}"
                                    class="text-navyBlue focus:ring-navyBlue"
                                    required
                                />

                                {{ $option->label }}
                            </label>
                        @endforeach
                    </div>

                    @if (! $subscribed)
                        <!-- Newsletter opt-in -->
                        <label class="mb-6 flex cursor-pointer items-start gap-3 text-sm text-gray-600">
                            <input
                                type="checkbox"
                                name="subscribe_newsletter"
                                value="1"
                                class="mt-1 text-navyBlue focus:ring-navyBlue"
                            />

                            @lang('poll::app.shop.poll.newsletter-checkbox')
                        </label>
                    @endif

                    <x-shop::button
                        button-type="submit"
                        :title="trans('poll::app.shop.poll.submit-vote')"
                        button-class="primary-button w-full py-3"
                    />
                </x-shop::form>
            @elseif ($pendingEmail)
                <!-- Code entry -->
                <p class="mb-4 max-w-[560px] text-sm text-gray-600">
                    @lang('poll::app.shop.poll.code-sent-to', ['email' => $pendingEmail])
                </p>

                <x-shop::form
                    :action="route('shop.poll.check_code', $poll->slug)"
                    method="POST"
                >
                    <x-shop::form.control-group class="mb-4">
                        <x-shop::form.control-group.label>
                            @lang('poll::app.shop.poll.verification-code')
                        </x-shop::form.control-group.label>

                        <x-shop::form.control-group.control
                            type="text"
                            name="code"
                            rules="required"
                            :label="trans('poll::app.shop.poll.verification-code')"
                            placeholder="123456"
                        />

                        <x-shop::form.control-group.error control-name="code" />
                    </x-shop::form.control-group>

                    <x-shop::button
                        button-type="submit"
                        :title="trans('poll::app.shop.poll.verify-code')"
                        button-class="primary-button w-full py-3"
                    />
                </x-shop::form>

                <form
                    action="{{ route('shop.poll.send_code', $poll->slug) }}"
                    method="POST"
                    class="mt-4"
                >
                    @csrf

                    <input type="hidden" name="email" value="{{ $pendingEmail }}" />

                    <button type="submit" class="text-sm text-gray-400 underline">
                        @lang('poll::app.shop.poll.resend-code')
                    </button>
                </form>
            @else
                <!-- Email verification -->
                <p class="mb-4 max-w-[560px] text-sm text-gray-600">
                    @lang('poll::app.shop.poll.verify-intro')
                </p>

                @if (! empty($oauthProviders))
                    <div class="mb-6 flex max-w-[560px] flex-col gap-3">
                        @foreach ($oauthProviders as $provider)
                            <a
                                href="{{ route('shop.poll.oauth_redirect', ['provider' => $provider, 'slug' => $poll->slug]) }}"
                                class="flex items-center justify-center gap-2 rounded-full border border-gray-200 py-3 text-base font-medium text-gray-800 transition-all hover:border-gray-400"
                            >
                                @includeIf('social_login::icons.'.$provider)

                                {{ ucfirst($provider) }}
                            </a>
                        @endforeach
                    </div>

                    <div class="mb-6 flex max-w-[560px] items-center gap-4">
                        <div class="h-px flex-1 bg-gray-200"></div>

                        <span class="text-sm text-gray-400">@lang('poll::app.shop.poll.or')</span>

                        <div class="h-px flex-1 bg-gray-200"></div>
                    </div>
                @endif

                <x-shop::form
                    :action="route('shop.poll.send_code', $poll->slug)"
                    method="POST"
                    class="max-w-[560px]"
                >
                    <x-shop::form.control-group class="mb-4">
                        <x-shop::form.control-group.label>
                            @lang('poll::app.shop.poll.email-label')
                        </x-shop::form.control-group.label>

                        <x-shop::form.control-group.control
                            type="email"
                            name="email"
                            rules="required|email"
                            :label="trans('poll::app.shop.poll.email-label')"
                        />

                        <x-shop::form.control-group.error control-name="email" />
                    </x-shop::form.control-group>

                    <x-shop::button
                        button-type="submit"
                        :title="trans('poll::app.shop.poll.send-code')"
                        button-class="primary-button w-full py-3"
                    />
                </x-shop::form>
            @endif
    </div>
</x-shop::layouts>
