@php
    // The headline's final period becomes a live status light.
    $head = rtrim($headline);
    $hasDot = str_ends_with($head, '.');
    if ($hasDot) { $head = substr($head, 0, -1); }
@endphp
<section id="top" class="hero" data-section="top" data-hero>
    <canvas class="hero-canvas" data-possibility aria-hidden="true"></canvas>

    <div class="hero-copy">
        <p class="kicker">{{ $role }} <span class="sep">/</span> {{ $location }} <span class="sep">/</span> open to relocation</p>

        <h1 class="hero-title">{{ $head }}@if($hasDot)<span class="live-period" aria-hidden="true"></span><span class="sr-only">.</span>@endif</h1>
        @if($subline)
            <p class="hero-sub">{{ $subline }}</p>
        @endif

        @if(!empty($s['owner_bio_short']))
            <p class="hero-bio">{{ $s['owner_bio_short'] }}</p>
        @endif

        <div class="hero-actions">
            <a href="#work" class="btn btn-signal">See the work <span aria-hidden="true">&darr;</span></a>
            <button type="button" class="btn btn-ghost" data-oncall-open>Ask the on-call</button>
            @if($cvReady)
                <a href="{{ route('cv.download') }}" class="btn btn-ghost" data-track="cv">Download CV</a>
            @else
                <span class="btn btn-ghost btn-soon" aria-disabled="true" title="The CV is being updated">CV <span class="soon">coming soon</span></span>
            @endif
        </div>
    </div>

    <div class="hero-readout" aria-live="polite">
        <span class="ro"><span class="ro-k">thinking about</span> <b data-ro-problem>...</b></span>
        <span class="ro"><span class="ro-k">checked</span> <b data-ro-checked>0</b></span>
        <span class="ro ro-found"><span class="ro-k">found</span> <b data-ro-found>searching</b></span>
        <span class="ro-help">I go through every possibility. Click anywhere to drop in a problem.</span>
        <button type="button" class="map-pause" data-hero-pause aria-pressed="false">pause</button>
    </div>
</section>
