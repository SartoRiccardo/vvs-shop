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

        @if ($poll->description)
            <div class="mb-6 text-base text-gray-600">
                {!! $poll->description !!}
            </div>
        @endif

        @if ($pollEnded)
            <!-- Poll ended: results are public -->
            <p class="pt-2 text-base font-medium text-gray-600">
                {!! $poll->copy('poll_ended') !!}
            </p>

            <div class="mt-8 flex flex-wrap justify-center gap-4">
                @foreach ($results as $option)
                    @if ($option->image)
                        <!-- Image option: exact vote-card layout + winner highlight -->
                        <div class="relative w-full max-w-[340px] {{ $loop->first ? '' : 'scale-95 opacity-80' }}">
                            @if ($loop->first && $option->votes > 0)
                                <div class="poll-stars" aria-hidden="true">
                                    @for ($i = 0; $i < 8; $i++)
                                        <span></span>
                                    @endfor
                                </div>

                                <span class="absolute left-4 top-4 z-10 rounded-full bg-navyBlue px-3 py-1 text-xs font-bold uppercase tracking-wide text-white">
                                    @lang('poll::app.shop.poll.winner')
                                </span>
                            @endif

                            <div class="relative z-10 rounded-xl border-2 p-3 {{ $loop->first && $option->votes > 0 ? 'border-navyBlue bg-navyBlue/5' : 'border-gray-200' }}">
                                <img
                                    src="{{ asset('storage/'.$option->image) }}"
                                    class="aspect-square w-full rounded-lg object-cover"
                                    alt="{{ $option->label }}"
                                />

                                <span class="mt-2 block text-center text-base font-medium">
                                    {{ $option->label }}
                                </span>
                            </div>
                        </div>
                    @else
                        <!-- Text option: result bar -->
                        <div class="sm:col-span-2 sm:col-start-1">
                            <div class="mb-1 flex items-center justify-between text-sm text-gray-600">
                                <span>
                                    {{ $option->label }}

                                    @if ($loop->first && $option->votes > 0)
                                        <span class="ml-1 rounded-full bg-navyBlue/10 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-navyBlue">
                                            @lang('poll::app.shop.poll.winner')
                                        </span>
                                    @endif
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
                    @endif
                @endforeach
            </div>
        @elseif ($voted)
            <!-- Already voted: personalized reveal, no results shown to anyone -->
            <p class="mb-4 text-base font-medium text-green-600">
                {{ $poll->copy('vote_registered') }}
            </p>

            @php
                $endsAt = $poll->ends_at;

                $countdown = $endsAt
                    ? $endsAt->diff(now())->format('%d,%h,%i,%s')
                    : null;
            @endphp

            @if ($endsAt)
                <!-- Countdown: centered, ticking -->
                <div
                    class="poll-countdown mx-auto mb-8 mt-6 grid w-fit grid-cols-4 gap-2 sm:gap-3"
                    data-ends="{{ $endsAt->timestamp * 1000 }}"
                >
                    @foreach (explode(',', $countdown) as $i => $value)
                        <div class="rounded-2xl border-2 border-gray-200 bg-white px-1.5 py-2 text-center sm:px-4 sm:py-4">
                            <div
                                class="text-xl font-bold text-navyBlue sm:text-3xl"
                                data-unit="{{ ['days', 'hours', 'minutes', 'seconds'][$i] }}"
                            >
                                {{ str_pad($value, 2, '0', STR_PAD_LEFT) }}
                            </div>

                            <div class="mt-1 text-[11px] uppercase tracking-wide text-gray-400">
                                @lang('poll::app.shop.poll.countdown.'.['days', 'hours', 'minutes', 'seconds'][$i])
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($votedOption?->result_html)
                <div class="poll-reveal mx-auto max-w-[820px]">
                    {!! $votedOption->result_html !!}
                </div>
            @elseif ($revealImage = $votedOption?->image)
                <div class="poll-reveal mx-auto max-w-[820px]">
                    <img src="{{ asset('storage/'.$revealImage) }}" alt="{{ $votedOption->label }}" />
                </div>
            @endif




            @if (! $subscribed)
                <!-- Newsletter plug after the reveal (panel like the /newsletter widget) -->
                <div class="poll-newsletter-plug mx-auto mt-8 max-w-[760px] rounded-2xl bg-black/5 px-8 py-10 text-center max-sm:px-4 max-sm:py-6">
                    <h2 class="italic text-navyBlue">
                        {{ $poll->copy('newsletter_plug_title') }}
                    </h2>

                    <p class="mt-1">
                        {!! $poll->copy('newsletter_plug_subtitle') !!}
                    </p>

                    <x-shop::newsletter class="mx-auto mt-6 !w-[600px] max-w-full" />
                </div>
            @endif
        @elseif ($voterEmail)
            <!-- Verified: vote form -->
            <p class="mb-4 mt-6 max-w-[720px] text-sm text-gray-600">
                @lang('poll::app.shop.poll.voting-as')

                <span class="font-medium text-navyBlue">{{ $voterEmail }}</span>

                <a
                    href="{{ route('shop.poll.view', $poll->slug) }}?forget=1"
                    class="pl-2 text-sm text-gray-400 underline"
                >
                    @lang('poll::app.shop.poll.not-you')
                </a>
            </p>

            @php
                $endsAt = $poll->ends_at;

                $countdown = $endsAt
                    ? $endsAt->diff(now())->format('%d,%h,%i,%s')
                    : null;
            @endphp

            @if ($endsAt)
                <!-- Countdown: centered, ticking -->
                <div
                    class="poll-countdown mx-auto mb-8 mt-6 grid w-fit grid-cols-4 gap-2 sm:gap-3"
                    data-ends="{{ $endsAt->timestamp * 1000 }}"
                >
                    @foreach (explode(',', $countdown) as $i => $value)
                        <div class="rounded-2xl border-2 border-gray-200 bg-white px-1.5 py-2 text-center sm:px-4 sm:py-4">
                            <div
                                class="text-xl font-bold text-navyBlue sm:text-3xl"
                                data-unit="{{ ['days', 'hours', 'minutes', 'seconds'][$i] }}"
                            >
                                {{ str_pad($value, 2, '0', STR_PAD_LEFT) }}
                            </div>

                            <div class="mt-1 text-[11px] uppercase tracking-wide text-gray-400">
                                @lang('poll::app.shop.poll.countdown.'.['days', 'hours', 'minutes', 'seconds'][$i])
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <x-shop::form
                id="poll-vote-form"
                :action="route('shop.poll.vote', $poll->slug)"
                method="POST"
                class="mx-auto flex w-full max-w-[90vw] flex-col gap-8"
            >
                <!-- Option cards: fixed width per option, centered -->
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    @foreach ($poll->options as $option)
                        <label class="relative w-full max-w-[340px] cursor-pointer rounded-xl border-2 border-gray-200 transition-all hover:border-navyBlue has-[:checked]:border-navyBlue has-[:checked]:bg-navyBlue/5">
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

                <!-- Newsletter: below the poll, full width -->
                <div>
                    @if ($countsDouble)
                        <p class="rounded-xl bg-navyBlue/5 px-5 py-4 text-sm text-gray-600">
                            {!! $poll->copy('newsletter_subscribed_note') !!}
                        </p>
                    @else
                        <fieldset>
                            <p class="mb-3 text-base font-medium text-gray-600">
                                {{ $poll->copy('newsletter_question') }}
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
                                            {{ $poll->copy('newsletter_yes') }}
                                        </span>

                                        <span class="mt-1 block text-sm text-gray-500">
                                            {!! $poll->copy('newsletter_yes_note') !!}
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
                                        {{ $poll->copy('newsletter_no') }}
                                    </span>
                                </label>
                            </div>
                        </fieldset>
                    @endif
                </div>

                <x-shop::button
                    id="poll-vote-submit"
                    button-type="submit"
                    :title="$poll->copy('submit_label')"
                    button-class="primary-button w-full !max-w-full py-3"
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

                        const button = document.getElementById('poll-vote-submit');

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
            <div class="mx-auto mt-6 max-w-[560px] rounded-2xl border-2 border-gray-200 px-8 py-8 text-center max-sm:px-4 max-sm:py-6">
                <p class="mb-5 text-sm text-gray-600">
                    {!! str_replace(':email', $pendingEmail, $poll->copy('code_sent_to')) !!}
                </p>

                <x-shop::form
                    :action="route('shop.poll.check_code', $poll->slug)"
                    method="POST"
                    class="text-left"
                >
                <x-shop::form.control-group class="mb-4">
                    <x-shop::form.control-group.label>
                        {{ $poll->copy('code_label') }}
                    </x-shop::form.control-group.label>

                    <x-shop::form.control-group.control
                        type="text"
                        name="code"
                        rules="required"
                        :label="$poll->copy('code_label')"
                        placeholder="123456"
                    />

                    <x-shop::form.control-group.error control-name="code" />
                </x-shop::form.control-group>

                <x-shop::button
                    button-type="submit"
                    :title="$poll->copy('verify_code_label')"
                    button-class="primary-button w-full !max-w-full py-3"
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
                        {{ $poll->copy('resend_code') }}
                    </button>
                </form>
            </div>
        @else
            <!-- Email verification -->
            <div class="mx-auto mt-6 max-w-[560px] rounded-2xl border-2 border-gray-200 px-8 py-8 text-center max-sm:px-4 max-sm:py-6">
                <p class="mb-5 text-sm text-gray-600">
                    {!! $poll->copy('verify_intro') !!}
                </p>

                @if (! empty($oauthProviders))
                    <div class="mb-6 flex flex-col gap-3">
                        @foreach ($oauthProviders as $provider)
                            <a
                                href="{{ route('shop.poll.oauth_redirect', ['provider' => $provider, 'slug' => $poll->slug]) }}"
                                class="flex items-center justify-center gap-2 rounded-full border border-gray-200 bg-white py-2.5 text-sm font-medium text-gray-800 no-underline transition-all hover:border-gray-400"
                            >
                                <span class="[&>svg]:h-6 [&>svg]:w-6">
                                    @includeIf('social_login::icons.'.$provider)
                                </span>

                                {{ ucfirst($provider) }}
                            </a>
                        @endforeach
                    </div>

                    <div class="mb-6 flex items-center gap-4">
                        <div class="h-px flex-1 bg-gray-200"></div>

                        <span class="text-sm text-gray-400">{{ $poll->copy('divider_label') }}</span>

                        <div class="h-px flex-1 bg-gray-200"></div>
                    </div>
                @endif

                <x-shop::form
                    :action="route('shop.poll.send_code', $poll->slug)"
                    method="POST"
                    class="text-left"
                >
                    <x-shop::form.control-group class="mb-4">
                        <x-shop::form.control-group.label>
                            {{ $poll->copy('email_label') }}
                        </x-shop::form.control-group.label>

                        <x-shop::form.control-group.control
                            type="email"
                            name="email"
                            rules="required|email"
                            :label="$poll->copy('email_label')"
                        />

                        <x-shop::form.control-group.error control-name="email" />
                    </x-shop::form.control-group>

                    <x-shop::button
                        button-type="submit"
                        :title="$poll->copy('send_code_label')"
                        button-class="primary-button w-full !max-w-full py-3"
                    />
                </x-shop::form>
            </div>
        @endif

            @push('styles')
                <style>
                    /* The site custom CSS caps newsletter containers at 30rem
                       (main div:has(> form.newsletter-form)); undo that for the
                       plug panel specifically. */
                    main div.poll-newsletter-plug:has(> form.newsletter-form) {
                        max-width: 760px !important;
                        padding: 2.5rem 2rem !important;
                    }

                    /* Reveal media styled like CMS content images. */
                    .poll-reveal img,
                    .poll-reveal video {
                        display: block;
                        width: 100%;
                        height: auto;
                        margin: 1.5rem auto;
                        border-radius: 12px;
                        box-shadow: 0 4px 16px rgba(0, 0, 0, .08);
                    }

                    @media (min-width: 768px) {
                        .poll-reveal img,
                        .poll-reveal video {
                            width: 80%;
                        }
                    }

                    .poll-reveal p {
                        color: #384860;
                        line-height: 1.6;
                        text-align: center;
                    }

                    .poll-reveal .muted {
                        color: #8A85A3;
                        font-size: .9em;
                        font-style: italic;
                    }

                    /* Winner stars: 4-point sparkles bursting outward from the
                       card border, each a slightly different shade of the
                       theme color. */
                    .poll-stars {
                        position: absolute;
                        inset: 0;
                        pointer-events: none;
                    }

                    .poll-stars span {
                        position: absolute;
                        width: 14px;
                        height: 14px;
                        background: rgb(var(--color-primary));
                        clip-path: polygon(50% 0%, 61% 39%, 100% 50%, 61% 61%, 50% 100%, 39% 61%, 0% 50%, 39% 39%);
                        opacity: 0;
                        transform: scale(0);
                        --dx: 0px;
                        --dy: -30px;
                        animation: poll-star-burst 3.5s ease-out infinite;
                    }

                    /* Anchor points around the border + outward direction */
                    .poll-stars span:nth-child(1) { top: 0;    left: 0;    --dx: -34px; --dy: -34px; }
                    .poll-stars span:nth-child(2) { top: 0;    left: 50%;  --dx: 0px;   --dy: -44px; filter: brightness(1.45); animation-delay: .5s; width: 11px; height: 11px; }
                    .poll-stars span:nth-child(3) { top: 0;    right: 0;   --dx: 34px;  --dy: -34px; animation-delay: 1s; width: 12px; height: 12px; }
                    .poll-stars span:nth-child(4) { top: 45%;  right: 0;   --dx: 44px;  --dy: 0px;   filter: brightness(1.3); animation-delay: 1.6s; }
                    .poll-stars span:nth-child(5) { bottom: 0; right: 0;   --dx: 34px;  --dy: 34px;  animation-delay: .8s; width: 11px; height: 11px; }
                    .poll-stars span:nth-child(6) { bottom: 0; left: 50%;  --dx: 0px;   --dy: 44px;  filter: brightness(1.5); animation-delay: 2s; width: 12px; height: 12px; }
                    .poll-stars span:nth-child(7) { bottom: 0; left: 0;    --dx: -34px; --dy: 34px;  filter: brightness(1.25); animation-delay: 1.3s; }
                    .poll-stars span:nth-child(8) { top: 45%;  left: 0;    --dx: -44px; --dy: 0px;   filter: brightness(1.4); animation-delay: 2.4s; width: 12px; height: 12px; }

                    @keyframes poll-star-burst {
                        0% {
                            transform: translate(0, 0) scale(0);
                            opacity: 0;
                        }

                        30% {
                            transform: translate(calc(var(--dx) * 0.3), calc(var(--dy) * 0.3)) scale(1);
                            opacity: 1;
                        }

                        70% {
                            transform: translate(calc(var(--dx) * 0.75), calc(var(--dy) * 0.75)) scale(0.75);
                            opacity: .85;
                        }

                        100% {
                            transform: translate(var(--dx), var(--dy)) scale(0);
                            opacity: 0;
                        }
                    }

                    @media (prefers-reduced-motion: reduce) {
                        .poll-stars span {
                            animation: none;
                            opacity: 0;
                        }
                    }

@media (prefers-reduced-motion: reduce) {
                        .poll-particles span {
                            animation: none;
                            opacity: 0;
                        }
                    }
                </style>
            @endpush

@push('scripts')
                <script type="module">
                    // Vue re-renders the page after mount, so nodes are re-queried
                    // on every tick instead of cached.
                    const tick = () => {
                        const countdown = document.querySelector('.poll-countdown');

                        if (! countdown) {
                            return;
                        }

                        const endsAt = parseInt(countdown.dataset.ends, 10);

                        const diff = Math.max(0, Math.floor((endsAt - Date.now()) / 1000));

                        const values = {
                            days: Math.floor(diff / 86400),
                            hours: Math.floor((diff % 86400) / 3600),
                            minutes: Math.floor((diff % 3600) / 60),
                            seconds: diff % 60,
                        };

                        countdown.querySelectorAll('[data-unit]').forEach((el) => {
                            el.textContent = String(values[el.dataset.unit]).padStart(2, '0');
                        });

                        if (diff <= 0) {
                            location.reload();
                        }
                    };

                    tick();

                    setInterval(tick, 1000);
                </script>
            @endpush

    </div>
</x-shop::layouts>
