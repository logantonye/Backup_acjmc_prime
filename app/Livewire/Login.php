<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use App\Concerns\Concerns\RateLimited;
use Illuminate\Support\Facades\Session;

#[Layout('components.layouts.dist')]
class Login extends Component
{
    use RateLimited;

    public string $email = '';

    public string $password = '';

    public function login()
    {
        $this->validate();
        $this->ensureIsNotRateLimited(monitor: $this->email, key: 'email');
        if (Auth::attempt($this->only(['email', 'password']))) {
            $this->limiterClear($this->email);
            Session::regenerate();
            $this->choke()->success(message: 'You have logged in successfully.', title: 'Welcome Back');
            return $this->redirect(route('dashboard'), navigate: true);
        }
        $this->limiterHit($this->email);
        $this->danger(title: 'Login Failed', message: 'Your credentials do not match our records.');
        $this->addError('password', 'Your credentials do not match our records.');
    }

    protected function rules()
    {
        return [
            'email' => ['required', 'email:rfc', 'exists:users,email'],
            'password' => ['required'],
        ];
    }
}
