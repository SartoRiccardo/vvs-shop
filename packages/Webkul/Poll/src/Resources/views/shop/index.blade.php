<!-- Page Layout -->
<x-shop::layouts>
    <!-- Page Title -->
    <x-slot:title>
        {{ $poll->question }}
    </x-slot>

    <div class="container mx-auto mt-8 max-w-[620px] px-[60px] max-lg:px-8">
            <!-- Question -->
            <h1>
                {{ $poll->question }}
            </h1>

            @if ($poll->description)
                <div class="mb-6 text-base text-gray-600">
                    {!! $poll->description !!}
                </div>
            @endif

            @if ($voted)
                <!-- Results -->
                <p class="mb-4 text-base font-medium text-green-600">
                    @lang('poll::app.shop.poll.vote-registered')
                </p>

                <div class="flex flex-col gap-5">
                    @foreach ($results as $option)
                        <div>
                            <div class="mb-1 flex items-center justify-between text-sm text-gray-600">
                                <span class="flex items-center gap-2">
                                    @if ($option->image)
                                        <img
                                            src="{{ asset('storage/'.$option->image) }}"
                                            class="h-8 w-8 rounded-lg object-cover"
                                            alt=""
                                        />
                                    @endif

                                    {{ $option->label }}
                                </span>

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
                <p class="mb-4 text-sm text-gray-600">
                    @lang('poll::app.shop.poll.voting-as')

                    <span class="font-medium text-navyBlue">{{ $voterEmail }}</span>

                    <a
                        href="{{ route('shop.poll.view', $poll->slug) }}?forget=1"
                        class="pl-2 text-sm text-gray-400 underline"
                    >
                        @lang('poll::app.shop.poll.not-you')
                    </a>
                </p>

                <x-shop::form
                    id="poll-vote-form"
                    :action="route('shop.poll.vote', $poll->slug)"
                    method="POST"
                >
                    <!-- Option cards -->
                    <div class="mb-10 grid gap-4 {{ $poll->options->firstWhere('image') ? 'grid-cols-2' : 'grid-cols-1' }}">
                        @foreach ($poll->options as $option)
                            <label class="relative cursor-pointer rounded-xl border-2 border-gray-200 transition-all hover:border-navyBlue has-[:checked]:border-navyBlue has-[:checked]:bg-navyBlue/5">
                                <input
                                    type="radio"
                                    name="option_id"
                                    value="{{ $option->id }}"
                                    class="absolute inset-0 h-full w-full cursor-pointer opacity-0"
                                    required
                                />

                                <span class="block p-3">
                                    @if ($option->image)
                                        <img
                                            src="{{ asset('storage/'.$option->image) }}"
                                            class="aspect-square w-full rounded-lg object-cover"
                                            alt="{{ $option->label }}"
                                        />
                                    @endif

                                    <span class="mt-2 block text-center text-base font-medium {{ $option->image ? '' : 'py-3 px-2' }}">
                                        {{ $option->label }}
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>

                    <!-- Newsletter -->
                    @if ($subscribed)
                        <p class="mb-6 rounded-xl bg-navyBlue/5 px-5 py-4 text-sm text-gray-600">
                            @lang('poll::app.shop.poll.newsletter-subscribed')
                        </p>
                    @else
                        <fieldset class="mb-6 pt-2">
                            <p class="mb-3 text-base font-medium text-gray-600">
                                @lang('poll::app.shop.poll.newsletter-question')
                            </p>

                            <div class="flex flex-col gap-3">
                                <label class="relative flex cursor-pointer items-start gap-3 rounded-xl border-2 border-gray-200 px-5 py-4 transition-all hover:border-navyBlue has-[:checked]:border-navyBlue has-[:checked]:bg-navyBlue/5">
                                    <input
                                        type="radio"
                                        name="newsletter_choice"
                                        value="yes"
                                        class="mt-1 h-4 w-4 shrink-0 accent-navyBlue"
                                        required
                                    />

                                    <span>
                                        <span class="block text-base font-medium">
                                            @lang('poll::app.shop.poll.newsletter-yes')
                                        </span>

                                        <span class="mt-1 block text-sm text-gray-500">
                                            @lang('poll::app.shop.poll.newsletter-yes-note')
                                        </span>
                                    </span>
                                </label>

                                <label class="relative flex cursor-pointer items-start gap-3 rounded-xl border-2 border-gray-200 px-5 py-4 transition-all hover:border-navyBlue has-[:checked]:border-navyBlue has-[:checked]:bg-navyBlue/5">
                                    <input
                                        type="radio"
                                        name="newsletter_choice"
                                        value="no"
                                        class="mt-1 h-4 w-4 shrink-0 accent-navyBlue"
                                        required
                                    />

                                    <span class="block text-base font-medium">
                                        @lang('poll::app.shop.poll.newsletter-no')
                                    </span>
                                </label>
                            </div>
                        </fieldset>
                    @endif

                    <x-shop::button
                        button-type="submit"
                        :title="trans('poll::app.shop.poll.submit-vote')"
                        button-class="primary-button w-full py-3"
                    />
                </x-shop::form>

                @pushOnce('scripts')
                    <!-- Submit stays disabled until every radio group has a pick. -->
                    <script type="module">
                        document.addEventListener('DOMContentLoaded', () => {
                            const form = document.getElementById('poll-vote-form');

                            if (! form) {
                                return;
                            }

                            const button = form.querySelector('button');

                            const groups = [...new Set(
                                [...form.querySelectorAll('input[type="radio"]')].map((input) => input.name)
                            )];

                            // Clicking a card must not scroll: label click would focus the
                            // radio, and focus scrolls its top edge into view. Preventing
                            // mousedown skips focus; the click still toggles the input.
                            form.addEventListener('mousedown', (event) => event.preventDefault());

                            const update = () => {
                                const answered = groups.every(
                                    (name) => form.querySelector(`input[name="${name}"]:checked`)
                                );

                                button.disabled = ! answered;

                                button.classList.toggle('opacity-50', ! answered);
                                button.classList.toggle('cursor-not-allowed', ! answered);
                            };

                            form.querySelectorAll('input[type="radio"]').forEach((input) => {
                                input.addEventListener('change', update);
                            });

                            update();
                        });
                    </script>
                @endPushOnce
            @elseif ($pendingEmail)
                <!-- Code entry -->
                <p class="mb-4 text-sm text-gray-600">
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
                <p class="mb-4 text-sm text-gray-600">
                    @lang('poll::app.shop.poll.verify-intro')
                </p>

                @if (! empty($oauthProviders))
                    <div class="mb-6 flex flex-col gap-3">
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

                    <div class="mb-6 flex items-center gap-4">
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
