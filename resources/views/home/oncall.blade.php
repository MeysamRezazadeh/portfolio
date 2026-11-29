<div class="oncall" data-oncall data-cv="{{ $cvReady ? route('cv.download') : '' }}">
    <div class="oncall-toast" data-oncall-toast hidden role="status">
        <span class="toast-k">on-call</span>
        <p data-oncall-toast-text></p>
        <button type="button" class="toast-x" data-oncall-toast-close aria-label="Dismiss">&times;</button>
    </div>

    <section class="oncall-panel" data-oncall-panel hidden role="dialog" aria-label="On-call assistant" aria-modal="false">
        <header class="oncall-head">
            <span><span class="dot dot-live" aria-hidden="true"></span> on-call <span class="muted">/ ask about {{ explode(' ', $name)[0] }}</span></span>
            <button type="button" class="oncall-x" data-oncall-close aria-label="Close">esc</button>
        </header>

        <div class="oncall-log" data-oncall-log aria-live="polite">
            <p class="line sys">connected. I watch this page and I know {{ explode(' ', $name)[0] }}'s work. type <b>help</b> for commands.</p>
        </div>

        <div class="oncall-suggest" data-oncall-suggest>
            <button type="button" data-ask="Who is he, in two sentences?">Who is he?</button>
            <button type="button" data-ask="think">Show me how he thinks</button>
            <button type="button" data-ask="incident">Break something</button>
            <button type="button" data-ask="Is he open to work?">Is he open to work?</button>
        </div>

        <form class="oncall-input" data-oncall-form autocomplete="off">
            <span class="prompt" aria-hidden="true">&rsaquo;</span>
            <label for="oncall-q" class="sr-only">Message</label>
            <input id="oncall-q" name="q" maxlength="500" placeholder="ask anything, or type help" data-oncall-input />
            <button type="submit" aria-label="Send">enter</button>
        </form>
    </section>
</div>
