@props(['room', 'showSize' => true])

@php
    $roomName = __('site.rooms.' . $room['slug'] . '.name');
@endphp

<article class="room-card group overflow-hidden rounded-[2rem] border border-[#e8dcc0] bg-[#fffdf9] shadow-[var(--shadow)]">
    <div class="overflow-hidden">
        <img
            src="{{ $room['image'] }}"
            alt="{{ $roomName }}"
            class="h-72 w-full object-cover transition duration-700 group-hover:scale-105"
        >
    </div>

    <div class="space-y-5 p-6 md:p-7">
        <div class="flex items-start justify-between gap-4">
            <h3 class="font-display text-3xl font-semibold text-[#1a241f]">{{ $roomName }}</h3>
            <span class="text-sm font-semibold uppercase tracking-[0.18em] text-[#a67b3f]">
                <bdi dir="ltr">{{ \App\Support\Currency::formatDh($room['price']) }}</bdi>
                <span class="block text-xs normal-case tracking-normal">{{ __('site.common.per_night') }}</span>
            </span>
        </div>

        <div class="flex flex-wrap gap-3 text-xs font-medium uppercase tracking-[0.16em] text-[#3b4b45]">
            <span class="rounded-full border border-[#d8c9a7] bg-[#f7f0e0] px-3 py-2">{{ __('site.rooms.' . $room['slug'] . '.capacity') }}</span>
            <span class="rounded-full border border-[#d8c9a7] bg-[#f7f0e0] px-3 py-2">{{ __('site.rooms.' . $room['slug'] . '.bed') }}</span>
            @if ($showSize && $room['surface'])
                <span class="rounded-full border border-[#d8c9a7] bg-[#f7f0e0] px-3 py-2">{{ $room['surface'] }}</span>
            @endif
        </div>

        <p class="text-base leading-7 text-[#4d5b56]">{{ __('site.rooms.' . $room['slug'] . '.short_description') }}</p>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('chambre.details', ['type' => $room['slug']]) }}" class="soft-button w-full justify-center">
                {{ __('site.common.view_details') }}
            </a>
            <a href="{{ route('reservations.create', ['room' => $room['slug']]) }}" class="gold-button w-full justify-center">
                {{ __('site.common.book_now') }}
            </a>
        </div>
    </div>
</article>
