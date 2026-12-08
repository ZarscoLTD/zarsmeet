@props(['compact' => false])
@php
    // festive offer set in Insights by Zarsx (Control center > Offers); cached 10 minutes, nothing shown when Insights cannot be reached
    $offer = \Illuminate\Support\Facades\Cache::remember('insights-offer-meet', 600, function () {
        try {
            return \Illuminate\Support\Facades\Http::timeout(3)->acceptJson()->get(rtrim((string) config('services.insights.url'), '/').'/api/public/offer', ['product' => 'meet'])->json('offer');
        } catch (\Throwable) {
            return null;
        }
    });
@endphp
@if (is_array($offer) && ! empty($offer['title']) && ($compact ?? false))
    {{-- inside the app (signed in): only a small greeting with a link to the offer; the full banner is for the public pages (owner 2026-11-20) --}}
    <div role="region" aria-label="Offer" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;justify-content:center;padding:5px 16px;font-size:13px;background:color-mix(in srgb,{{ e($offer['colors'][0] ?? '#4f46e5') }} 10%,transparent);border-bottom:1px solid color-mix(in srgb,{{ e($offer['colors'][0] ?? '#4f46e5') }} 25%,transparent)">
        <span>{{ $offer['emoji'] ?? '' }} {{ ! empty($offer['festival']) ? 'Happy '.$offer['festival'].'! ' : '' }}Best wishes from Zarsx.</span>
        @if (! empty($offer['cta_url']) && str_starts_with($offer['cta_url'], 'https://'))<a href="{{ $offer['cta_url'] }}" target="_blank" rel="noopener" style="font-weight:600">Check the offer</a>@endif
    </div>
@elseif (is_array($offer) && ! empty($offer['title']))
    <div role="region" aria-label="Offer" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;justify-content:center;padding:8px 16px;color:#fff;font-size:14px;background:linear-gradient(90deg,{{ e($offer['colors'][0] ?? '#4f46e5') }},{{ e($offer['colors'][1] ?? '#7c3aed') }})">
        <span>{{ $offer['emoji'] ?? '' }} <strong>{{ $offer['title'] }}</strong>@if (! empty($offer['text'])) - {{ $offer['text'] }}@endif @if (! empty($offer['code'])) Code <b>{{ $offer['code'] }}</b>@endif</span>
        @if (! empty($offer['cta_url']) && str_starts_with($offer['cta_url'], 'https://'))<a href="{{ $offer['cta_url'] }}" style="color:#fff;font-weight:700">{{ $offer['cta_label'] ?: 'See offer' }}</a>@endif
        @if (! empty($offer['offline_text']))<small style="flex-basis:100%;text-align:center">{{ $offer['offline_text'] }}@if (! empty($offer['offline_url']) && str_starts_with($offer['offline_url'], 'https://')) <a href="{{ $offer['offline_url'] }}" style="color:#fff;font-weight:700">Ask us</a>@endif</small>@endif
    </div>
    @if (($offer['theme'] ?? 'none') !== 'none')
        {{-- the festival's look while its offer runs: a colour strip on top of every page --}}
        <div aria-hidden="true" style="position:fixed;inset:0 0 auto 0;height:4px;z-index:90;pointer-events:none;background:linear-gradient(90deg,{{ e($offer['colors'][0] ?? '#4f46e5') }},{{ e($offer['colors'][1] ?? '#7c3aed') }},{{ e($offer['colors'][0] ?? '#4f46e5') }})"></div>
    @endif
@endif
