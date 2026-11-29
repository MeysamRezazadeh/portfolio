@php
    use App\Http\Controllers\HomeController;
    $layers = \App\Models\Project::LAYERS;
@endphp
<section id="work" class="section" data-section="work">
    <header class="section-head">
        <p class="section-index">02 <span class="sep">/</span> work</p>
        <h2 class="section-title">Things I built and still run.</h2>
    </header>

    <div class="services-head" aria-hidden="true">
        <span>service</span><span>state</span><span>layers I own</span>
    </div>

    @forelse($featured as $project)
        @php
            $sc    = $project->showcase ?? [];
            $video = $sc['video'] ?? [];
            $owned = $sc['owned'] ?? [];
            $host  = !empty($sc['link']) ? preg_replace('#^https?://(www\.)?#', '', rtrim($sc['link'], '/')) : null;
        @endphp
        <article class="service" id="project-{{ $project->slug }}" data-project="{{ $project->slug }}" data-view="demo">
            <div class="service-row">
                <h3 class="service-name"><span class="dot dot-live" aria-hidden="true"></span>{{ $project->title }}</h3>
                <span class="service-state">{{ ($sc['state'] ?? 'live') === 'offline' ? 'offline' : 'live' }}</span>
                <ol class="layer-bars" aria-label="Layers I owned: {{ collect($owned)->map(fn ($k) => $layers[$k] ?? $k)->implode(', ') }}">
                    @foreach($layers as $key => $label)
                        <li @class(['on' => in_array($key, $owned, true)]) title="{{ $label }}"></li>
                    @endforeach
                </ol>
            </div>

            <div class="service-meta">
                <span class="kind kind-{{ $sc['kind'] ?? 'own' }}">{{ HomeController::kindLabel($sc) }}</span>
                @if(!empty($sc['since']))<span class="meta-since">live since {{ $sc['since'] }}</span>@endif
                @if($host)
                    <a class="live-link" href="{{ $sc['link'] }}" target="_blank" rel="noopener" data-status-url="{{ $sc['link'] }}">
                        <span class="status-dot" aria-hidden="true"></span>{{ $host }} <span aria-hidden="true">&nearr;</span>
                    </a>
                @endif
                @if(!empty($sc['under']))
                    <span class="view-switch" role="tablist" aria-label="View">
                        <button type="button" role="tab" aria-selected="true" data-view-btn="demo">Demo</button>
                        <button type="button" role="tab" aria-selected="false" data-view-btn="under">Under the hood</button>
                    </span>
                @endif
            </div>

            <div class="service-grid" data-view-panel="demo">
                <div class="devices" data-devices>
                    @if(!empty($video['desktop']))
                        <div class="device device-desktop">
                            <div class="device-bar" aria-hidden="true"><i></i><i></i><i></i><span>{{ $project->slug }} / demo account</span></div>
                            <video class="device-video" muted playsinline loop preload="none" data-autoplay data-track="video-desktop"
                                   poster="{{ asset($video['desktop']['poster'] ?? '') }}" aria-label="{{ $project->title }} running on desktop">
                                @if(!empty($video['desktop']['mp4']))<source src="{{ asset($video['desktop']['mp4']) }}" type="video/mp4">@endif
                                @if(!empty($video['desktop']['webm']))<source src="{{ asset($video['desktop']['webm']) }}" type="video/webm">@endif
                            </video>
                        </div>
                    @endif
                    @if(!empty($video['mobile']))
                        <div class="device device-phone">
                            <video class="device-video" muted playsinline loop preload="none" data-autoplay data-track="video-mobile"
                                   poster="{{ asset($video['mobile']['poster'] ?? '') }}" aria-label="{{ $project->title }} running on a phone">
                                @if(!empty($video['mobile']['mp4']))<source src="{{ asset($video['mobile']['mp4']) }}" type="video/mp4">@endif
                                @if(!empty($video['mobile']['webm']))<source src="{{ asset($video['mobile']['webm']) }}" type="video/webm">@endif
                            </video>
                        </div>
                    @endif
                </div>

                <div class="service-body">
                    <pre class="boot" data-boot aria-hidden="true">$ boot {{ $project->slug }}</pre>
                    @if(!empty($sc['kicker']))<p class="kicker">{{ $sc['kicker'] }}</p>@endif
                    <p class="service-summary">{{ $sc['summary'] ?? $project->tagline }}</p>
                    @if(!empty($sc['stats']))
                        <dl class="stats">
                            @foreach($sc['stats'] as [$value, $label])
                                <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                            @endforeach
                        </dl>
                        @if(!empty($sc['stats_note']))<p class="stats-note">{{ $sc['stats_note'] }}</p>@endif
                    @endif

                    @if(!empty($sc['does']))
                        <ul class="does">@foreach($sc['does'] as $line)<li>{{ $line }}</li>@endforeach</ul>
                    @endif

                    <div class="owned">
                        <p class="owned-label">My part</p>
                        <ol class="layers-strip">
                            @foreach($layers as $key => $label)
                                <li @class(['on' => in_array($key, $owned, true)])>{{ $label }}</li>
                            @endforeach
                        </ol>
                        @if(!empty($sc['part']))<p class="owned-note">{{ $sc['part'] }}</p>@endif
                    </div>
                </div>
            </div>

            @if(!empty($sc['under']))
                <div class="under" data-view-panel="under" hidden>
                    <div class="under-map">
                        @foreach($sc['under'] as [$tier, $items])
                            <div class="under-tier" style="--i: {{ $loop->index }}">
                                <span class="under-k">{{ $tier }}</span>
                                <div class="under-items">
                                    @foreach($items as [$name, $detail])
                                        <span class="under-item"><b>{{ $name }}</b>@if($detail)<i>{{ $detail }}</i>@endif</span>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="under-side">
                        @if(!empty($sc['origin']))
                            <p class="owned-label">How it started</p>
                            <p class="under-origin">{{ $sc['origin'] }}</p>
                        @endif
                        @if(!empty($sc['stack']))
                            <p class="owned-label">Stack</p>
                            <p class="service-stack">{{ $sc['stack'] }}</p>
                        @endif
                        @if(!empty($sc['board']))
                            <p class="owned-label">How I pick what to build next</p>
                            <button type="button" class="board" data-lightbox="{{ asset($sc['board']['image']) }}" data-caption="{{ $sc['board']['caption'] }}">
                                <img src="{{ asset($sc['board']['image']) }}" alt="{{ $sc['board']['caption'] }}" loading="lazy" width="1250" height="558">
                                <span class="board-k board-impact" aria-hidden="true">impact &uarr;</span>
                                <span class="board-k board-effort" aria-hidden="true">effort &rarr;</span>
                                <span class="board-k board-done" aria-hidden="true">shipped</span>
                            </button>
                            <p class="board-note">{{ $sc['board']['note'] }}</p>
                        @endif
                    </div>
                </div>
            @endif

            @if(!empty($sc['shots']))
                <ul class="shots" aria-label="{{ $project->title }} screenshots">
                    @foreach($sc['shots'] as $shot)
                        <li>
                            <button type="button" class="shot" data-lightbox="{{ asset($shot['src']) }}" data-caption="{{ $shot['caption'] ?? '' }}">
                                <img src="{{ asset($shot['src']) }}" alt="{{ $project->title }}: {{ $shot['caption'] ?? 'screenshot' }}" loading="lazy" width="1440" height="900">
                                <span>{{ $shot['caption'] ?? '' }}</span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            @endif
        </article>
    @empty
        <p class="muted">Projects are on their way.</p>
    @endforelse

    <dialog class="lightbox" data-lightbox-dialog aria-label="Screenshot">
        <form method="dialog"><button class="lightbox-close" aria-label="Close">close <kbd>esc</kbd></button></form>
        <img alt="" data-lightbox-img>
        <p data-lightbox-caption></p>
    </dialog>
</section>
