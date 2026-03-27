<?php

namespace App\Livewire;

use App\Concerns\RateLimited;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Component;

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
            flash()->success(message: 'You have logged in successfully.', title: 'Welcome Back');

            return $this->redirect(route('dashboard'), navigate: true);
        }
        $this->limiterHit($this->email);
        flash()->error(title: 'Login Failed', message: 'Your credentials do not match our records.');
        $this->addError('password', 'Your credentials do not match our records.');
    }

    protected function rules()
    {
        return [
            'email' => ['required', 'email:rfc'],
            'password' => ['required'],
        ];
    }
}
