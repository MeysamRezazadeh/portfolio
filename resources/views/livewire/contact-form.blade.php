<div>
    @if($sent)
        <div class="form-done" x-data x-init="setTimeout(() => $wire.set('sent', false), 9000)">
            <p class="form-done-k">delivered</p>
            <p>Got it. I'll reply by email.</p>
        </div>
    @else
        <form wire:submit="submit" class="form" novalidate>
            @if($error)
                <p class="form-fail">That didn't go through on my side. Email me directly instead.</p>
            @endif

            <div class="form-row">
                <div class="field">
                    <label for="contact-name">Name</label>
                    <input id="contact-name" type="text" wire:model="name" autocomplete="name" />
                    @error('name') <span class="field-err">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label for="contact-email">Email</label>
                    <input id="contact-email" type="email" wire:model="email" autocomplete="email" />
                    @error('email') <span class="field-err">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="field">
                <label for="contact-subject">Subject <span class="muted">optional</span></label>
                <input id="contact-subject" type="text" wire:model="subject" />
                @error('subject') <span class="field-err">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="contact-message">Message</label>
                <textarea id="contact-message" rows="5" wire:model="message"></textarea>
                @error('message') <span class="field-err">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn btn-signal" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="submit">Send</span>
                <span wire:loading wire:target="submit">Sending</span>
            </button>
        </form>
    @endif
</div>
