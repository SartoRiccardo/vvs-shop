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
