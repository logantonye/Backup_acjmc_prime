<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use App\Concerns\Concerns\RateLimited;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Computed;

#[Layout('components.layouts.dist')]
class Login extends Component
{
    use RateLimited;

    public string $agency = '';

    public string $email = '';

    public string $password = '';

    private array $others = [
        'high-court',
        'high-court-division',
        'pod',
        'magistrate-court',
        'magistrate-court-division'
    ];

    public function mount()
    {
        $roles = json_decode(file_get_contents(database_path('seeders/json/agencies.json')), associative: true);
        dd($roles);
    }

    #[Computed()]
    public function agencies()
    {
        return json_decode(file_get_contents(database_path('seeders/json/agencies.json')), associative: true);
    }

    public function login()
    {
        $this->validate();
        $this->ensureIsNotRateLimited(monitor: $this->email, key: 'email');
        if (!in_array($this->agency, $this->others)) {
            if (Auth::attempt($this->only(['email', 'password']))) {
                $this->limiterClear($this->email);
                Session::regenerate();
                $this->choke()->success(message: 'You have logged in successfully.', title: 'Welcome Back');
                return $this->redirect(route('dashboard'), navigate: true);
            }
        }
        $this->limiterHit($this->email);
        $this->danger(title: 'Login Failed', message: 'Your credentials do not match our records.');
        $this->addError('password', 'Your credentials do not match our records.');
    }

    protected function rules()
    {
        return [
            'email' => ['required', 'email:rfc'],
            'password' => ['required'],
            'agency' => ['required'],
        ];
    }
}
