@php
    $job = collect($experience)->first(fn ($e) => ($e['kind'] ?? '') === 'Job');
    $degree = $education[0] ?? null;
@endphp
<section class="glance" aria-label="At a glance">
    <dl class="glance-grid">
        <a class="glance-item" href="#project-eshterakyar">
            <dt>now</dt>
            <dd>Building Eshterakyar <span>open to full-stack roles and relocation</span></dd>
        </a>
        @if($job)
            <a class="glance-item" href="#journey">
                <dt>last job</dt>
                <dd>{{ $job['role'] }} <span>{{ $job['org'] }}, {{ str_replace(' - ', ' to ', $job['when']) }}</span></dd>
            </a>
        @endif
        <a class="glance-item" href="#journey">
            <dt>shipping since</dt>
            <dd>2017 <span>apps, APIs, servers</span></dd>
        </a>
        <a class="glance-item" href="#how">
            <dt>works in</dt>
            <dd>Flutter, Laravel <span>Go, Python, Docker</span></dd>
        </a>
        @if($degree)
            <a class="glance-item" href="#journey">
                <dt>degree</dt>
                <dd>{{ $degree['degree'] }} <span>{{ \Illuminate\Support\Str::afterLast($degree['when'], ' ') }}</span></dd>
            </a>
        @endif
        <a class="glance-item" href="#contact">
            <dt>reach me</dt>
            <dd>Telegram or email <span>fastest replies</span></dd>
        </a>
    </dl>
</section>
