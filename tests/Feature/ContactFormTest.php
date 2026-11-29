<?php

use App\Jobs\NotifyContactSubmission;
use App\Livewire\ContactForm;
use App\Models\Contact;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

it('validates the form', function () {
    Livewire::test(ContactForm::class)
        ->set('email', 'not-an-email')
        ->call('submit')
        ->assertHasErrors(['name', 'email', 'message']);
});

it('saves a message and queues the notification', function () {
    Queue::fake();

    Livewire::test(ContactForm::class)
        ->set('name', 'Jane')
        ->set('email', 'jane@example.com')
        ->set('message', 'We have a role that might interest you.')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('sent', true);

    expect(Contact::where('email', 'jane@example.com')->exists())->toBeTrue();
    Queue::assertPushed(NotifyContactSubmission::class);
});
