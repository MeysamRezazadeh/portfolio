@php
    // keys match Project::LAYERS
    $layers = \App\Models\Project::LAYERS;
    $rows = [
        'idea'         => ['I spot a need people already lose time or money on, and I can tell early if it will pay.', []],
        'product'      => ["I don't draw the screens. I work out how a person will get it on the first try.", []],
        'apps'         => ['One codebase, every screen: web, phone and desktop.', ['Flutter', 'Dart', 'Riverpod', 'Firebase']],
        'api'          => ['APIs that answer fast and never make the user wait on slow work.', ['Laravel', 'PHP', 'REST', 'Sanctum', 'Filament']],
        'architecture' => ['How the pieces fit, so the next feature is cheap instead of scary.', ['Queues', 'Horizon', 'Reverb', 'PostgreSQL', 'MariaDB', 'Redis']],
        'infra'        => ['The servers, the deploys, and the way around whatever blocks them.', ['Docker', 'Linux', 'Nginx', 'HAProxy', 'GitHub Actions', 'CI/CD']],
        'monitoring'   => ['I hear about a problem before the users do.', ['Synthetic probes', 'Health checks', 'Log watching', 'Alerts']],
    ];
@endphp
<section id="how" class="section how" data-section="how">
    <div class="how-grid">
        <header class="section-head how-head">
            <p class="section-index">01 <span class="sep">/</span> how I work</p>
            <h2 class="section-title">One person, every layer.</h2>
            <p class="section-lede">Most teams hand a product from person to person. I carry it the whole way, so nothing gets lost between the layers.</p>

            <div class="enjoy" data-enjoy>
                <p class="owned-label">What I enjoy</p>
                <ul>
                    <li><span class="tick" aria-hidden="true"></span><p><b>Small tasks, checked off.</b> I break big work into small steps and enjoy ticking each one off. Discipline is what keeps a project on track.</p></li>
                    <li><span class="tick" aria-hidden="true"></span><p><b>Code that grows without me.</b> Clean, simple architecture that anyone can understand and add the next feature to, now or years from now.</p></li>
                    <li><span class="tick" aria-hidden="true"></span><p><b>Tools people use every day.</b> My favorite work is the kind that quietly makes someone's job easier, every single day.</p></li>
                </ul>
            </div>

            <div class="ai-era">
                <p class="ai-era-k"><span class="dot dot-live" aria-hidden="true"></span> built for the AI era</p>
                <h3>Stack is a detail.</h3>
                @if(!empty($s['stack_statement']))
                    <p>{{ $s['stack_statement'] }}</p>
                @endif
                <ul>
                    <li>AI writes a lot of the code now. I decide what gets built, how it fits together, and whether it is good enough to ship.</li>
                    <li>So a new language or framework is days of learning, not a reason to say no.</li>
                    <li>I also put AI inside products: plant recognition and an AI assistant in Giyahban, and the on-call engineer on this page.</li>
                </ul>
            </div>

            <div class="chaos-hud" data-chaos-hud hidden>
                <span class="chaos-title">Chaos drill</span>
                <span>uptime <b data-chaos-uptime>100.0</b>%</span>
                <span><b data-chaos-time>20</b>s left</span>
                <span class="chaos-tip">click a red layer to bring it back</span>
            </div>
        </header>

        <div class="layer-rail" data-layers>
        <span class="rail-line" aria-hidden="true"><span class="rail-signal" data-rail-signal></span></span>
        <ol>
            @foreach($rows as $key => [$line, $tools])
                <li class="layer-row" data-layer="{{ $key }}" tabindex="-1">
                    <span class="layer-n">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <div class="layer-main">
                        <h3 class="layer-name">{{ $layers[$key] }}</h3>
                        <p class="layer-line">{{ $line }}</p>
                        @if($tools)
                            <p class="layer-tools">@foreach($tools as $t)<span>{{ $t }}</span>@endforeach</p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
        </div>
    </div>
</section>
