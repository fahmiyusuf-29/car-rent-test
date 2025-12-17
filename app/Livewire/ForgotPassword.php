<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;

class ForgotPassword extends Component
{
    public $email;
    public $step = 1; // 1 = enter email, 2 = enter new password
    public $new_password, $new_password_confirmation;
    public $show_new = false, $show_confirm = false;
    public $user_id;

    public function verifyEmail()
    {
        $this->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.exists' => 'Email tidak terdaftar',
        ]);

        $user = User::where('email', $this->email)->first();
        $this->user_id = $user->id;
        $this->step = 2;
    }

    public function resetPassword()
    {
        $this->validate([
            'new_password' => 'required|min:8|confirmed',
        ], [
            'new_password.required' => 'Password baru wajib diisi',
            'new_password.min' => 'Password minimal 8 karakter',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $user = User::find($this->user_id);
        $user->password = Hash::make($this->new_password);
        $user->save();

        session()->flash('success', 'Password berhasil direset! Silakan login dengan password baru Anda.');
        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.forgot-password');
    }
}
