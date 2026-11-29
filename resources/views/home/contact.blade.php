<section id="contact" class="section contact" data-section="contact">
    <header class="section-head">
        <p class="section-index">07 <span class="sep">/</span> contact</p>
        <h2 class="section-title">Got something that needs building?</h2>
        @if(!empty($s['availability']))
            <p class="section-lede">{{ $s['availability'] }}</p>
        @endif
        <p class="contact-fast"><span class="dot dot-live" aria-hidden="true"></span> Telegram or email is the fastest way to reach me.</p>
    </header>

    <div class="contact-grid">
        <div class="channels">
            <button type="button" class="channel channel-main" data-copy="{{ $email }}" aria-label="Copy email address {{ $email }}">
                <span class="channel-k">email</span>
                <span class="channel-v">{{ $email }}</span>
                <span class="channel-act" data-copy-label>copy</span>
            </button>
            @if($telegram)
                <a class="channel" href="{{ $tgUrl }}" target="_blank" rel="noopener">
                    <span class="channel-k">telegram</span><span class="channel-v">{{ $telegram }}</span><span class="channel-act">open</span>
                </a>
            @endif
            @if($linkedin)
                <a class="channel" href="{{ $linkedin }}" target="_blank" rel="noopener">
                    <span class="channel-k">linkedin</span><span class="channel-v">{{ preg_replace('#^https?://(www\.)?#', '', $linkedin) }}</span><span class="channel-act">open</span>
                </a>
            @endif
            @if($cvReady)
                <a class="channel" href="{{ route('cv.download') }}" data-track="cv">
                    <span class="channel-k">cv</span><span class="channel-v">{{ config('portfolio.cv_name') }}</span><span class="channel-act">download</span>
                </a>
            @else
                <span class="channel channel-soon">
                    <span class="channel-k">cv</span><span class="channel-v">Being updated</span><span class="channel-act">soon</span>
                </span>
            @endif
            @if($github)
                <a class="channel" href="{{ $github }}" target="_blank" rel="noopener">
                    <span class="channel-k">github</span><span class="channel-v">{{ preg_replace('#^https?://(www\.)?#', '', $github) }}</span><span class="channel-act">open</span>
                </a>
            @endif
        </div>

        <div class="contact-form">
            <livewire:contact-form />
        </div>
    </div>
</section>
