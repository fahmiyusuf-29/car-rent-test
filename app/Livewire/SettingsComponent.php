<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class SettingsComponent extends Component
{
    public $current_password, $new_password, $new_password_confirmation;
    public $show_current = false, $show_new = false, $show_confirm = false;

    public function changePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'Password saat ini wajib diisi',
            'new_password.required' => 'Password baru wajib diisi',
            'new_password.min' => 'Password baru minimal 8 karakter',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $user = User::find(Auth::id());

        // Check if current password is correct
        if (!Hash::check($this->current_password, $user->password)) {
            session()->flash('error', 'Password saat ini tidak sesuai!');
            return;
        }

        // Update password
        $user->password = Hash::make($this->new_password);
        $user->save();

        session()->flash('success', 'Password berhasil diubah!');
        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
    }

    public function render()
    {
        return view('livewire.settings-component');
    }
}
