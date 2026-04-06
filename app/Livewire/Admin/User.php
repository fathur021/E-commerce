<?php

namespace App\Livewire\Admin;
use App\Models\User as UserModel;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class User extends Component
{
    public function render()
    {
        $users = UserModel::all();
        return view('livewire.admin.user',[
            'users' => $users
        ]);
    }
}
