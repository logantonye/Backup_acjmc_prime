<?php

namespace App\Livewire\App\Action;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class Logout extends Component
{
    public function logout()
    {
        Auth::guard('web')->logout();
        Session::invalidate();
        Session::regenerateToken();
        return $this->redirect(route('login'), navigate: true);
    }

    public function render()
    {
        return view('livewire.app.action.logout');
    }
}
