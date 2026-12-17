<!-- Page Layout -->
<x-shop::layouts>
    @push('meta')
        @if ($poll->hide_from_seo)
            <meta
                name="robots"
                content="noindex, nofollow"
            >
        @endif

        {{-- Social embeds read these regardless of the robots tag --}}
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $poll->question }}">
        <meta property="og:description" content="{{ strip_tags($poll->description) }}">
        <meta property="og:url" content="{{ route('shop.poll.view', $poll->slug) }}">

        @if ($poll->image)
            <meta property="og:image" content="{{ $poll->image_url }}">
            <meta name="twitter:card" content="summary_large_image">
        @endif
    @endpush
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
                        <div class="relative w-full max-w-[340px]" style="isolation: isolate" {{ $loop->first ? '' : 'scale-95 opacity-80' }}">
                            @if ($loop->first && $option->votes > 0)
                                <canvas
                                    id="poll-stars-canvas"
                                    class="absolute -inset-16 w-[calc(100%+128px)] h-[calc(100%+128px)] pointer-events-none"
                                    aria-hidden="true"
                                ></canvas>

                                <span class="absolute left-4 top-4 z-10 rounded-full bg-navyBlue px-3 py-1 text-xs font-bold uppercase tracking-wide text-white">
                                    @lang('poll::app.shop.poll.winner')
                                </span>
                            @endif

                            <div class="relative z-10 rounded-xl border-2 p-3 bg-white {{ $loop->first && $option->votes > 0 ? 'border-navyBlue' : 'border-gray-200' }}">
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

            <!-- Newsletter plug after the results; subscribers get a
               browse button (per-poll url/label, defaults below) -->
            @if ($subscribed)
                <div class="mt-10 text-center">
                    <a
                        href="{{ $poll->browse_url ?: 'https://smallplushies.com/touhou-project' }}"
                        class="primary-button mx-auto"
                    >
                        {{ $poll->browse_label ?: 'Browse Plushies' }}
                    </a>
                </div>
            @else
            <div class="poll-newsletter-plug mx-auto mt-10 max-w-[760px] rounded-2xl bg-black/5 px-8 py-10 text-center max-sm:px-4 max-sm:py-6">
                <h2 class="italic text-navyBlue">
                    {{ $poll->copy('newsletter_plug_title') }}
                </h2>

                <p class="mt-1">
                    {!! $poll->copy('newsletter_plug_subtitle') !!}
                </p>

                <x-shop::newsletter class="mx-auto mt-6 !w-[600px] max-w-full" />
            </div>
            @endif
        @elseif ($voted)
            <!-- Already voted: personalized reveal, no results shown to anyone -->

                @include('poll::shop.partials.countdown')

            <!-- Reveal: the character's photo, then its per-option custom
               line, then the generic confirmation last. -->
            <div class="poll-reveal mx-auto max-w-[820px]">
                @if ($revealImage = $votedOption?->image_win ?: $votedOption?->image)
                    <img src="{{ asset('storage/'.$revealImage) }}" alt="{{ $votedOption->label }}" />
                @endif

                @if ($votedOption?->result_html)
                    <div class="mt-4 text-center text-lg italic">
                        {!! $votedOption->result_html !!}
                    </div>
                @endif
            </div>

            <p class="mt-6 text-center text-base font-medium text-green-600">
                {{ $poll->copy('vote_registered') }}
            </p>




            <!-- Newsletter plug after the reveal; subscribers get the
               browse button instead -->
            @if ($subscribed)
                <div class="mt-8 text-center">
                    <a
                        href="{{ $poll->browse_url ?: 'https://smallplushies.com/touhou-project' }}"
                        class="primary-button mx-auto"
                    >
                        {{ $poll->browse_label ?: 'Browse Plushies' }}
                    </a>
                </div>
            @else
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

                @include('poll::shop.partials.countdown')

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
                                data-sad="{{ $option->image_sad ? asset('storage/'.$option->image_sad) : '' }}"
                                data-happy="{{ $option->image_happy ? asset('storage/'.$option->image_happy) : '' }}"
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

                <!-- Newsletter: below the poll, full width. Subscribers skip
                   the question; pre-poll subscribers additionally get told
                   their vote counts double. -->
                <div class="relative" style="isolation: isolate">
                    @if ($subscribed)
                        @if ($countsDouble)
                            <p class="rounded-xl bg-navyBlue/5 px-5 py-4 text-sm text-gray-600">
                                {!! $poll->copy('newsletter_subscribed_note') !!}
                            </p>
                        @endif
                    @else
                        <fieldset class="relative z-10 rounded-2xl border-2 border-gray-200 bg-white px-5 py-4">
                            <p class="mb-3 text-base font-medium text-gray-600">
                                {{ $poll->copy('newsletter_question') }}
                            </p>

                            <div class="flex flex-col gap-3 max-md:mt-6">
                                <div class="relative">
                                    <img
                                        id="newsletter-sad-peek"
                                        src=""
                                        alt=""
                                        class="poll-peek"
                                    />

                                    <!-- Clapping hands: only on the yes state, tied
                                       to the happy peek. Right hand is the same
                                       asset mirrored in CSS. -->
                                    <div
                                        id="newsletter-hands"
                                        aria-hidden="true"
                                    >
                                        <img
                                            src="{{ asset('themes/shop/default/images/hands/hand-left.png?v=2') }}"
                                            alt=""
                                            class="poll-hand poll-hand-left"
                                        />

                                        <img
                                            src="{{ asset('themes/shop/default/images/hands/hand-left.png?v=2') }}"
                                            alt=""
                                            class="poll-hand poll-hand-right"
                                        />

                                        <!-- Resting hands: draped over the card's
                                           top edge, flanking the character. Show
                                           on peeking + sad states; the clap pair
                                           replaces them on yes. Same asset
                                           mirrored in CSS. -->
                                        <img
                                            src="{{ asset('themes/shop/default/images/hands/hand-rest.png?v=2') }}"
                                            alt=""
                                            class="poll-rest-hand poll-rest-left"
                                        />

                                        <img
                                            src="{{ asset('themes/shop/default/images/hands/hand-rest.png?v=2') }}"
                                            alt=""
                                            class="poll-rest-hand poll-rest-right"
                                        />
                                    </div>

                                    <label class="relative z-10 flex cursor-pointer items-start gap-3 rounded-xl border-2 border-gray-200 bg-white px-5 py-4 transition-all hover:border-navyBlue has-[:checked]:border-navyBlue">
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
                                </div>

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

                            </div>
                        </fieldset>
                    @endif
                </div>

                <x-shop::button
                    id="poll-vote-submit"
                    button-type="submit"
                    :title="$poll->copy('submit_label')"
                    button-class="primary-button block w-full max-w-[340px] mx-auto mt-8 py-3"
                />
            </x-shop::form>

            @push('scripts')
                <script type="module">
                    // The selected option's character peeks from behind the
                    // newsletter yes card: rises up on option select, fully out
                    // + shaking on "no", happy + squeeze on "yes".
                    // Polled + delegated: Vue re-renders replace the peek node on
                    // every validation pass, so nothing cached survives.
                    let peekState = null;
                    let shaking = false;

                    // Erratic shake: position-only random jitter around the
                    // resting spot, ~50ms steps. rAF loop re-queries the node
                    // every frame (Vue re-renders replace it) and self-stops
                    // once the state moves off "no".
                    const startShake = () => {
                        if (shaking) {
                            return;
                        }

                        shaking = true;

                        let last = 0;
                        const k = matchMedia('(max-width: 767.98px)').matches ? 0.8 : 1;

                        const jitter = (now) => {
                            const peek = document.getElementById('newsletter-sad-peek');

                            if (! shaking || ! peek || peekState !== 'no') {
                                shaking = false;

                                if (peek) {
                                    peek.style.transform = '';
                                }

                                return;
                            }

                            if (now - last >= 50) {
                                last = now;
                                peek.style.transform = `translate(${(Math.random() * 2 - 1) * 4 * k}px, ${(Math.random() * 2 - 1) * 3 * k}px)`;
                            }

                            requestAnimationFrame(jitter);
                        };

                        requestAnimationFrame(jitter);
                    };

                    const syncPeek = () => {
                        const peek = document.getElementById('newsletter-sad-peek');

                        if (! peek) {
                            return;
                        }

                        const option = document.querySelector('input[name="option_id"]:checked');
                        const choice = document.querySelector('input[name="newsletter_choice"]:checked');

                        const state = ! option || ! option.dataset.sad
                            ? 'none'
                            : choice?.value === 'yes'
                                ? 'yes'
                                : choice?.value === 'no'
                                    ? 'no'
                                    : 'small';

                        const sadUrl = option?.dataset.sad;
                        const happyUrl = option?.dataset.happy || sadUrl;

                        if (state === 'yes') {
                            if (peek.getAttribute('src') !== happyUrl) {
                                peek.src = happyUrl;
                            }
                        } else if (sadUrl && peek.getAttribute('src') !== sadUrl) {
                            peek.src = sadUrl;
                        }

                        // Hidden state parks the image fully behind the opaque
                        // card (top: 0); the existing top transition makes it
                        // rise out from below instead of just appearing.
                        peek.classList.toggle('poll-peek-hidden', state === 'none');

                        // Hands clap only on the happy (yes) state; the resting
                        // pair drapes on the card for peeking (small) + sad (no).
                        const hands = document.getElementById('newsletter-hands');

                        if (hands) {
                            hands.classList.toggle('poll-hands-on', state === 'yes');
                            hands.classList.toggle('poll-rest-on', state === 'small' || state === 'no');
                        }

                        if (peekState === state) {
                            return;
                        }

                        peek.classList.remove('poll-peek-hidden', 'poll-peek-small', 'poll-peek-full', 'poll-peek-squeeze');

                        if (state === 'small') {
                            peek.classList.add('poll-peek-small');
                        }

                        if (state === 'full') {
                            peek.classList.add('poll-peek-full');
                        }

                        if (state === 'no') {
                            peek.classList.add('poll-peek-full');
                            startShake();
                        }

                        if (state === 'yes') {
                            peek.classList.add('poll-peek-full', 'poll-peek-squeeze');
                        }

                        peekState = state;
                    };

                    document.addEventListener('change', syncPeek);
                    setInterval(syncPeek, 300);
                    syncPeek();
                </script>
            @endpush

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
                        // Scoped to labels only — blanket prevention also killed
                        // the submit button's click in some browsers.
                        form.addEventListener('mousedown', (event) => {
                            if (event.target.closest('label')) {
                                event.preventDefault();
                            }
                        });

                        const update = () => {
                            const answered = groups.every(
                                (name) => form.querySelector(`input[name="${name}"]:checked`)
                            );

                            button.disabled = ! answered;

                            button.classList.toggle('opacity-50', ! answered);
                            button.classList.toggle('cursor-not-allowed', ! answered);
                        };

                        // Delegated on document + periodic re-check: Vue re-renders
                        // replace the radios mid-session, which strands listeners
                        // attached at load and leaves the button stuck disabled.
                        document.addEventListener('change', (event) => {
                            if (event.target && form.contains(event.target)) {
                                update();
                            }
                        });

                        setInterval(update, 500);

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
            @include('poll::shop.partials.countdown')
        </div>

        <!-- Full-bleed hero: image edge to edge, panel centered on desktop -->
        <div class="relative">
                @if ($poll->image)
                    <img
                        src="{{ $poll->image_url }}"
                        class="block h-[calc(100svh-76px)] w-full object-cover"
                        alt="{{ $poll->question }}"
                    />
                @endif

                <!-- Verification panel: centered over the hero on every screen -->
                <div class="absolute left-1/2 top-1/2 w-[calc(100%-48px)] max-w-[520px] -translate-x-1/2 -translate-y-1/2 rounded-2xl border border-gray-200 bg-white/95 px-6 py-6 text-center shadow-[0_8px_32px_rgba(0,0,0,0.3)] backdrop-blur-sm sm:px-8 sm:py-8">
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
        </div>

        <div class="container"></div>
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

                    /* Sad/happy peek: anchored to the yes card's top border,
                       strictly behind it — the card's opaque background
                       occludes the overlap. */
                    .poll-peek {
                        position: absolute;
                        right: .75rem;
                        height: 4.5rem;
                        width: auto;
                        z-index: 0;
                        pointer-events: none;
                        top: -2.9rem;
                        transition: top .3s ease-out;
                    }

                    .poll-peek-full {
                        top: -4rem;
                    }

                    .poll-peek-hidden {
                        top: 0;
                    }

                    /* Everything 80% of desktop on mobile. */
                    @media (max-width: 767.98px) {
                        .poll-peek {
                            height: 3.6rem;
                            top: -2.32rem;
                            right: .6rem;
                        }

                        .poll-peek-full {
                            top: -3.2rem;
                        }
                    }

                    .poll-peek-squeeze {
                        animation: poll-peek-squeeze .5s ease-out;
                        transform-origin: bottom center;
                    }

                    /* Clapping hands: a palm-to-palm pair right beside the
                       peeking character, on top of the yes card (z-20). Hidden
                       unless .poll-hands-on. The clap snaps outward+down
                       (linear, fast) and recoils with a bottom-anchored
                       squash and ease-out. The right hand mirrors the same
                       asset, so its keyframe bakes the flip. */
                    .poll-hand {
                        position: absolute;
                        top: -1.25rem;
                        height: 1.45rem;
                        width: auto;
                        z-index: 20;
                        pointer-events: none;
                        opacity: 0;
                        transition: opacity .15s ease-out;
                    }

                    .poll-hand-left {
                        right: 2.6rem;
                    }

                    .poll-hand-right {
                        right: 3.3rem;
                        transform: scaleX(-1);
                    }

                    .poll-hands-on .poll-hand {
                        opacity: 1;
                        /* bottom origin: anchors the clap-frame squish without
                           disturbing the mirrored flip (x-center) or the
                           rotation chain (carries its own pivot) */
                        transform-origin: 50% 100%;
                        animation: poll-clap .15s infinite;
                    }

                    /* Leading scale() = the squish: hands squash slightly
                       upward at the clap frame, bottom pinned. */
                    @keyframes poll-clap {
                        0% {
                            transform: translateX(.25rem) translateY(.1rem) scale(1, 1) translate(-50%, 100%) rotate(15deg) translate(50%, -100%);
                            animation-timing-function: linear;
                        }

                        /* clap reached… */
                        20% {
                            transform: translateX(0) translateY(0) scale(1.12, .75) translate(-50%, 100%) rotate(0deg) translate(50%, -100%);
                        }

                        /* …held briefly so the squish reads, then recoil */
                        50% {
                            transform: translateX(0) translateY(0) scale(1.12, .75) translate(-50%, 100%) rotate(0deg) translate(50%, -100%);
                            animation-timing-function: cubic-bezier(.16, 1, .3, 1);
                        }

                        100% {
                            transform: translateX(.25rem) translateY(.1rem) scale(1, 1) translate(-50%, 100%) rotate(15deg) translate(50%, -100%);
                        }
                    }

                    .poll-hands-on .poll-hand-right {
                        animation-name: poll-clap-mirrored;
                    }

                    @keyframes poll-clap-mirrored {
                        0% {
                            transform: scaleX(-1) translateX(.25rem) translateY(.1rem) scale(1, 1) translate(-50%, 100%) rotate(15deg) translate(50%, -100%);
                            animation-timing-function: linear;
                        }

                        20% {
                            transform: scaleX(-1) translateX(0) translateY(0) scale(1.12, .75) translate(-50%, 100%) rotate(0deg) translate(50%, -100%);
                        }

                        50% {
                            transform: scaleX(-1) translateX(0) translateY(0) scale(1.12, .75) translate(-50%, 100%) rotate(0deg) translate(50%, -100%);
                            animation-timing-function: cubic-bezier(.16, 1, .3, 1);
                        }

                        100% {
                            transform: scaleX(-1) translateX(.25rem) translateY(.1rem) scale(1, 1) translate(-50%, 100%) rotate(15deg) translate(50%, -100%);
                        }
                    }

                    @media (max-width: 767.98px) {
                        .poll-hand {
                            height: 1.15rem;
                            top: -1rem;
                        }

                        .poll-hand-left {
                            right: 2.2rem;
                        }

                        .poll-hand-right {
                            right: 2.9rem;
                        }

                    }

                    /* Resting hands: draped over the card's top edge on either
                       side of the character (knuckles above the border, fingers
                       lying on the card). Visible in the peeking + sad states,
                       hidden on yes (clap pair takes over) and none. */
                    .poll-rest-hand {
                        position: absolute;
                        top: -.3rem;
                        height: .84rem;
                        width: auto;
                        z-index: 20;
                        pointer-events: none;
                        opacity: 0;
                        transition: opacity .15s ease-out;
                    }

                    .poll-rest-left {
                        right: 3.7rem;
                        transform: scaleX(-1);
                    }

                    .poll-rest-right {
                        right: .9rem;
                    }

                    .poll-rest-on .poll-rest-hand {
                        opacity: 1;
                    }

                    /* Mobile overrides must come AFTER the base rules — same
                       specificity, so source order decides. */
                    @media (max-width: 767.98px) {
                        .poll-rest-hand {
                            height: auto;
                            width: 1.125rem; /* 18px */
                            top: -.12rem;
                        }

                        .poll-rest-left {
                            right: 3.2rem;
                        }

                        .poll-rest-right {
                            right: .65rem;
                        }
                    }

                    /* Release only: starts squashed, springs back with a
                       slight overshoot. No buildup. */
                    @keyframes poll-peek-squeeze {
                        0% { transform: scale(1.2, 0.8); }
                        55% { transform: scale(0.95, 1.06); }
                        100% { transform: scale(1, 1); }
                    }


                </style>
            @endpush

@push('scripts')
                <script type="module">
                    // 200 sparkles hugging the winner card border. Each has a
                    // lifespan: fades in, twinkles with a slight outward drift,
                    // fades out, then is re-seeded elsewhere on the border.
                    // The canvas node is re-acquired every frame because Vue
                    // re-renders the page.
                    const dpr = window.devicePixelRatio || 1;
                    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;

                    let canvas = null;
                    let ctx = null;

                    const stars = [];

                    const seed = () => {
                        const w = canvas.width;
                        const h = canvas.height;
                        const inset = 64 * dpr;
                        const jitter = 8 * dpr;
                        const t = Math.random();

                        let x, y;

                        // settle somewhere along the card's border rectangle
                        const side = Math.floor(Math.random() * 4);

                        if (side === 0) { x = inset + t * (w - inset * 2); y = inset; }
                        else if (side === 1) { x = w - inset; y = inset + t * (h - inset * 2); }
                        else if (side === 2) { x = inset + t * (w - inset * 2); y = h - inset; }
                        else { x = inset; y = inset + t * (h - inset * 2); }

                        // small outward jitter so they hug the border loosely
                        const dx = x - w / 2;
                        const dy = y - h / 2;
                        const len = Math.hypot(dx, dy) || 1;

                        x += (dx / len) * Math.random() * jitter;
                        y += (dy / len) * Math.random() * jitter;

                        // outward drift direction, very slight
                        const drift = (0.02 + Math.random() * 0.04) * dpr;

                        stars.push({
                            x, y,
                            driftX: (dx / len) * drift,
                            driftY: (dy / len) * drift,
                            size: (3.5 + Math.random() * 5.5) * dpr,
                            base: 0.35 + Math.random() * 0.65,
                            phase: Math.random() * Math.PI * 2,
                            twinkle: 0.6 + Math.random() * 1.6,
                            age: 0,
                            lifetime: 4 + Math.random() * 3,
                        });
                    };

                    const drawStar = (s, time) => {
                        const outer = s.size * (0.85 + 0.15 * Math.sin(time * s.twinkle + s.phase));
                        const inner = outer * 0.38;

                        ctx.beginPath();

                        for (let i = 0; i < 8; i++) {
                            const rad = i % 2 === 0 ? outer : inner;
                            const ang = (i * Math.PI) / 4 - Math.PI / 2;
                            ctx.lineTo(s.x + Math.cos(ang) * rad, s.y + Math.sin(ang) * rad);
                        }

                        ctx.closePath();

                        // twinkle in place + fade envelope over the star's lifetime
                        const twinkleAlpha = s.base * (0.55 + 0.45 * Math.sin(time * s.twinkle + s.phase));
                        const edge = Math.min(s.age / 0.6, 1, (s.lifetime - s.age) / 0.6);

                        ctx.fillStyle = 'rgba(75, 73, 133, ' + (twinkleAlpha * Math.max(0, edge)) + ')';
                        ctx.fill();
                    };

                    const frame = () => {
                        if (! canvas || ! canvas.isConnected) {
                            canvas = document.getElementById('poll-stars-canvas');

                            if (canvas) {
                                ctx = canvas.getContext('2d');
                                canvas.width = canvas.offsetWidth * dpr;
                                canvas.height = canvas.offsetHeight * dpr;

                                while (stars.length < 200) {
                                    seed();
                                }
                            }
                        }

                        if (ctx) {
                            const dt = 1 / 60;
                            const time = performance.now() / 1000;

                            ctx.clearRect(0, 0, canvas.width, canvas.height);

                            for (let i = 0; i < stars.length; i++) {
                                const s = stars[i];

                                s.age += dt;

                                if (! reduced) {
                                    s.x += s.driftX * dt * 60;
                                    s.y += s.driftY * dt * 60;
                                }

                                if (s.age >= s.lifetime) {
                                    stars[i] = null;
                                    continue;
                                }

                                drawStar(s, time);
                            }

                            for (let i = stars.length - 1; i >= 0; i--) {
                                if (stars[i] === null) {
                                    stars.splice(i, 1);
                                    seed();
                                }
                            }
                        }

                        requestAnimationFrame(frame);
                    };

                    frame();
                </script>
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
