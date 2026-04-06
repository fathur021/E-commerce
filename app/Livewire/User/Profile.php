<?php

namespace App\Livewire\User;

use Livewire\Component;
use Illuminate\View\View;
use Livewire\Attributes\Layout;

#[Layout('layouts.user')]
class Profile extends Component
{
    public function render(): View
    {
        return view('livewire.user.profile');
    }
}
