<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Userprofile extends Component
{
    public $phone = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $user;

    public function mount()
    {
        $this->user = Auth::user();
        $this->email = $this->user->email;
        $this->phone = $this->user->phone;
    }

    public function render()
    {
        return view('livewire.admin.userprofile');
    }

    public function updateprofile()
    {
        $this->validate([
            'phone' => 'required|min:10',
            'email' => 'required|email|unique:users,email,' . $this->user->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $data = [
            'phone' => $this->phone,
            'email' => $this->email,
        ];

        // Only change the password when a new one was entered.
        if (filled($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        $this->user->update($data);

        $this->reset('password', 'password_confirmation');

        session()->flash('success', 'User profile updated successfully!');
    }
}
