<section id="journey" class="section" data-section="journey">
    <header class="section-head">
        <p class="section-index">04 <span class="sep">/</span> since 2017</p>
        <h2 class="section-title">Shipping real things since 2017.</h2>
    </header>

    <div class="journey-grid">
        <div class="experience">
            <p class="owned-label">Experience</p>
            <p class="exp-note">Every team I have worked with still calls me when something breaks, even years later. I like to stay reliable after the job is done.</p>
            <ol>
                @foreach($experience as $e)
                    <li>
                        <span class="exp-when">{{ $e['when'] }}</span>
                        <span class="exp-main"><b>{{ $e['org'] }}</b><span>{{ $e['role'] }}</span><i>{{ $e['line'] }}</i></span>
                        <span class="exp-kind">{{ $e['kind'] }}</span>
                    </li>
                @endforeach
            </ol>
            @if(!empty($education))
                <p class="owned-label">Education</p>
                <ol class="education">
                    @foreach($education as $ed)
                        <li>
                            <span class="exp-when">{{ $ed['when'] }}</span>
                            <span class="exp-main"><b>{{ $ed['degree'] }}</b><span>{{ $ed['school'] }}</span>@if(!empty($ed['line']))<i>{{ $ed['line'] }}</i>@endif</span>
                        </li>
                    @endforeach
                </ol>
            @endif
            @if($cvReady)
                <a href="{{ route('cv.download') }}" class="btn btn-signal" data-track="cv">Download CV</a>
            @else
                <span class="btn btn-ghost btn-soon" aria-disabled="true">CV <span class="soon">coming soon</span></span>
            @endif
        </div>

        <ol class="timeline-v" data-timeline>
            @foreach($journey as $j)
                <li class="tl-item">
                    <span class="tl-year">{{ $j['year'] }}</span>
                    <div class="tl-body">
                        <h3>{{ $j['title'] }}</h3>
                        <p>{{ $j['line'] }}</p>
                        @if(!empty($j['image']))
                            <button type="button" @class(['tl-img', 'tl-img-wide' => !empty($j['wide'])]) data-lightbox="{{ asset($j['image']) }}" data-caption="{{ $j['year'] }}: {{ $j['title'] }}">
                                <img src="{{ asset($j['image']) }}" alt="{{ $j['alt'] ?? $j['title'] }}" loading="lazy" width="{{ !empty($j['wide']) ? 1800 : 900 }}" height="{{ !empty($j['wide']) ? 900 : 675 }}">
                            </button>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
