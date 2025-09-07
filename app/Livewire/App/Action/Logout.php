<?php

namespace App\Livewire\App\Action;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class Logout extends Component
{
    public function logout()
    {
        Auth::guard('web')->logout();
        Session::invalidate();
        Session::regenerateToken();
        $this->redirect(route('login'), navigate: true);
        flash()->info(message: 'You have been logged out successfully.', title: 'Logged Out');
    }

    public function render()
    {
        return view('livewire.app.action.logout');
    }
}
