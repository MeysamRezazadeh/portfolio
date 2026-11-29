@php
    $suspects = [
        ['id' => 'cpu',     'label' => 'Servers',        'sub' => 'CPU, memory, disk', 'lines' => ['cpu 23%  mem 41%  disk 38%', 'load avg 0.62', 'status: healthy']],
        ['id' => 'db',      'label' => 'Database',       'sub' => 'PostgreSQL',        'lines' => ['connections 18/200', 'p95 query 9 ms', 'replication lag 0 s']],
        ['id' => 'queue',   'label' => 'Queue',          'sub' => 'Redis + Horizon',   'lines' => ['whatsapp queue wait 0.3 s', 'jobs processed: 1,204 / 10 min', 'failed: 0']],
        ['id' => 'deploy',  'label' => 'Last deploy',    'sub' => '2 days ago',        'lines' => ['release 2026.11.24 #41', 'no changes in the send path', 'rollback not needed']],
        ['id' => 'vendor',  'label' => 'WhatsApp itself','sub' => 'their status page', 'lines' => ['status.whatsapp: operational', 'no reported outages', 'other senders unaffected']],
        ['id' => 'relay',   'label' => 'Relay tunnel',   'sub' => 'server abroad',     'lines' => ['tunnel up, rtt 41 ms', 'tls handshake ok', 'requests forwarded: 100%']],
        ['id' => 'session', 'label' => 'Gateway session','sub' => 'the linked phone',  'lines' => ['session state: logged_out', 'since 03:04, device unlinked', 'api still answers 200 OK'], 'cause' => true],
    ];
@endphp
<section id="incident" class="section" data-section="incident">
    <header class="section-head">
        <p class="section-index">06 <span class="sep">/</span> how I think</p>
        <h2 class="section-title">When something breaks, I check what nobody checks.</h2>
        <p class="section-lede">The hero up top is how my head works. Here you get to do it yourself. Find the cause.</p>
    </header>

    <div class="incident" data-incident>
        <div class="incident-alert" data-incident-alert>
            <span class="alert-tag">incident</span>
            <p><b>WhatsApp posts aren't arriving.</b> Customers noticed at 03:12. Every dashboard is green.</p>
            <button type="button" class="btn btn-signal btn-sm" data-incident-start>Investigate</button>
        </div>

        <div class="incident-board" data-incident-board hidden>
            <div class="suspects" role="list">
                @foreach($suspects as $sx)
                    <button type="button" role="listitem" class="suspect" data-suspect="{{ $sx['id'] }}" @if(!empty($sx['cause'])) data-cause @endif
                            data-lines='@json($sx['lines'])'>
                        <span class="suspect-label">{{ $sx['label'] }}</span>
                        <span class="suspect-sub">{{ $sx['sub'] }}</span>
                        <span class="suspect-state" aria-hidden="true"></span>
                    </button>
                @endforeach
            </div>

            <div class="term" aria-live="polite">
                <div class="term-bar"><span>incident-0312.log</span><span data-incident-checks>0 checks</span></div>
                <pre class="term-body" data-incident-log>$ waiting for your first check</pre>
            </div>
        </div>

        <div class="incident-resolve" data-incident-resolve hidden>
            <p class="resolve-k">resolved in <b data-incident-count>0</b> checks</p>
            <h3>Nothing was down. That's why nothing was red.</h3>
            <p>The phone that WhatsApp was linked to got logged out. The servers, the queue and the API all kept answering "OK", so every uptime check stayed green while messages went nowhere.</p>
            <p>That's why I don't trust uptime checks on their own. In what I build, a probe sends a real message through each platform and waits to see it arrive, so a failure like this shows up before customers do.</p>
            <button type="button" class="btn btn-ghost btn-sm" data-incident-reset>Run it again</button>
        </div>
    </div>
</section>
