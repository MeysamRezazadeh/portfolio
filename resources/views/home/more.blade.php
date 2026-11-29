@php use App\Http\Controllers\HomeController; @endphp
@if($cards->isNotEmpty())
<section id="more" class="section" data-section="more">
    <header class="section-head">
        <p class="section-index">03 <span class="sep">/</span> more I've shipped</p>
        <h2 class="section-title">Own products, client work, and problems I just fixed.</h2>
    </header>

    <ul class="cards">
        @foreach($cards as $project)
            @php
                $sc = $project->showcase ?? [];
                $state = $sc['state'] ?? 'internal';
                $host = !empty($sc['link']) ? ($sc['link_label'] ?? preg_replace('#^https?://(www\.)?#', '', rtrim($sc['link'], '/'))) : null;
            @endphp
            <li class="card" id="project-{{ $project->slug }}">
                @if($project->cardImage())
                    <button type="button" class="card-img" data-lightbox="{{ asset($project->cardImage()) }}" data-caption="{{ $sc['image_caption'] ?? $project->title }}">
                        <img src="{{ asset($project->cardImage()) }}" alt="{{ $project->title }}" loading="lazy" width="800" height="475">
                    </button>
                @endif
                <div class="card-body">
                    <p class="card-top">
                        <span class="kind kind-{{ $sc['kind'] ?? 'own' }}">{{ HomeController::kindLabel($sc) }}</span>
                        @if(!empty($sc['since']))<span class="meta-since">{{ $sc['since'] }}</span>@endif
                    </p>
                    <h3 class="card-title">{{ $project->title }}</h3>
                    <p class="card-text">{{ $sc['summary'] ?? $project->tagline }}</p>
                    @if(!empty($sc['note']))<p class="card-note">{{ $sc['note'] }}</p>@endif
                    @if(!empty($sc['tags']))
                        <p class="layer-tools">@foreach($sc['tags'] as $t)<span>{{ $t }}</span>@endforeach</p>
                    @endif
                </div>
                <p class="card-foot">
                    @if($state === 'live' && $host)
                        <a class="live-link" href="{{ $sc['link'] }}" target="_blank" rel="noopener" data-status-url="{{ $sc['link'] }}">
                            <span class="status-dot" aria-hidden="true"></span>{{ $host }} <span aria-hidden="true">&nearr;</span>
                        </a>
                    @elseif($state === 'offline')
                        <span class="state-off">offline right now</span>
                    @else
                        <span class="state-int"><span class="dot dot-live" aria-hidden="true"></span> {{ $sc['state_note'] ?? 'internal' }}</span>
                    @endif
                </p>
            </li>
        @endforeach
    </ul>
</section>
@endif
