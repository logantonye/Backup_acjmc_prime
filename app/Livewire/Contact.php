<?php

namespace App\Livewire;

use App\Concerns\RateLimited;
use App\Models\Contact as ModelsContact;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('components.layouts.dist')]
class Contact extends Component
{
    use RateLimited;

    #[Validate('required', 'max:225')]
    public $name;

    #[Validate('required', 'max:225')]
    public $email;

    #[Validate('required', 'max:225')]
    public $phone;

    #[Validate(['required', 'max:1024'])]
    public $message;

    public function submit()
    {
        $this->validate();
        $this->ensureIsNotRateLimited(monitor: request()->ip(), attempts: 1);
        $contact = ModelsContact::query()->create($this->only([
            'name',
            'email',
            'phone',
            'message',
        ]));
        $this->reset();
        $this->limiterHit(request()->ip());
        flash()->success(title: 'Message Submitted', message: 'Your message has successfully been submitted, Thank you for reaching out');
    }

    public function render()
    {
        return view('livewire.contact');
    }
}
