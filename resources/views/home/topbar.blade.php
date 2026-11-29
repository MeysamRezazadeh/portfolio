<header class="topbar" data-topbar>
    <a href="#top" class="topbar-mark" aria-label="{{ $name }}, back to top">
        <svg class="mark" viewBox="0 0 32 32" aria-hidden="true">
            <g fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4">
                <path class="mark-dim" d="M5.5 16H11.5M11.5 16L18 8.5M11.5 16L18 23.5M18 8.5L26.5 5.5M18 8.5L26.5 12"/>
                <path class="mark-path" d="M5.5 16H11.5L18 23.5L26 20.5"/>
            </g>
            <circle class="mark-root" cx="5.5" cy="16" r="2.7"/>
            <circle class="mark-dot" cx="26" cy="20.5" r="3"/>
        </svg>
        <span class="topbar-name">{{ strtolower($name) }}</span>
    </a>

    <nav class="topbar-nav" aria-label="Sections">
        <a href="#how">how I work</a>
        <a href="#work">work</a>
        <a href="#journey">since 2017</a>
        <a href="#contact">contact</a>
    </nav>

    <div class="topbar-right">
        <span class="topbar-clock" title="Local time where I am">
            {{ strtoupper(explode(',', $location)[0]) }} <time data-clock data-tz="Asia/Yerevan">--:--</time>
        </span>
        <button type="button" class="oncall-pill" data-oncall-open aria-haspopup="dialog">
            <span class="dot dot-live" aria-hidden="true"></span>
            on-call
            <kbd aria-hidden="true">/</kbd>
        </button>
    </div>
</header>
