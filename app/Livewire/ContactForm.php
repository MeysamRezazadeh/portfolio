<?php

namespace App\Livewire;

use App\Jobs\NotifyContactSubmission;
use App\Models\Contact;
use Livewire\Component;

class ContactForm extends Component
{
    public string $name    = '';
    public string $email   = '';
    public string $subject = '';
    public string $message = '';

    public bool $sent  = false;
    public bool $error = false;

    protected array $rules = [
        'name'    => ['required', 'string', 'min:2',  'max:100'],
        'email'   => ['required', 'email',  'max:150'],
        'subject' => ['nullable', 'string', 'max:150'],
        'message' => ['required', 'string', 'min:10', 'max:5000'],
    ];

    protected array $messages = [
        'name.required'    => 'Your name is required.',
        'email.required'   => 'A valid email is required.',
        'email.email'      => 'Please enter a valid email address.',
        'message.required' => 'A message is required.',
        'message.min'      => 'Please write a little more, at least 10 characters.',
    ];

    public function submit(): void
    {
        $this->validate();
        $this->error = false; // clear any previous error state

        try {
            $subject = $this->subject ?: 'Portfolio contact';

            Contact::create([
                'name'    => $this->name,
                'email'   => $this->email,
                'subject' => $subject,
                'message' => $this->message,
                'source'  => 'contact_form',
            ]);

            // Fire-and-forget: email + Telegram, zero impact on response time
            NotifyContactSubmission::dispatch(
                name:    $this->name,
                email:   $this->email,
                subject: $subject,
                message: $this->message,
            );

            $this->reset(['name', 'email', 'subject', 'message']);
            $this->sent = true;
        } catch (\Exception $e) {
            report($e);
            $this->error = true;
        }
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}