<?php

namespace App\Livewire\App\Action;

use App\Concerns\Concerns\Notification;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class Logout extends Component
{
    use Notification;

    public function logout()
    {
        Auth::guard('web')->logout();
        Session::invalidate();
        Session::regenerateToken();
        $this->choke()->info(message: 'You have been logged out successfully.', title: 'Logged Out');
        return $this->redirect(route('login'), navigate: true);
    }

    public function render()
    {
        return view('livewire.app.action.logout');
    }
}
