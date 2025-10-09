<?php

namespace App\Livewire;

use App\Models\Contact;
use Livewire\Component;

class ContactForm extends Component
{
    public $name = '';
    public $email = '';
    public $subject = '';
    public $message = '';
    public $isSubmitted = false;

    protected $rules = [
        'name' => 'required|min:2|max:100',
        'email' => 'required|email|max:150',
        'subject' => 'required|min:5|max:150',
        'message' => 'required|min:10|max:1000',
    ];

    protected $messages = [
        'name.required' => 'Name is required',
        'name.min' => 'Name must be at least 2 characters',
        'email.required' => 'Email is required',
        'email.email' => 'Please enter a valid email address',
        'subject.required' => 'Subject is required',
        'subject.min' => 'Subject must be at least 5 characters',
        'message.required' => 'Message is required',
        'message.min' => 'Message must be at least 10 characters',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function submit()
    {
        $this->validate();

        Contact::create([
            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject,
            'message' => $this->message,
            'is_read' => false,
        ]);

        // Reset form
        $this->reset(['name', 'email', 'subject', 'message']);
        $this->isSubmitted = true;

        // Hide success message after 5 seconds
        $this->dispatch('hideSuccessMessage');
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
