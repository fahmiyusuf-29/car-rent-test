<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProfileComponent extends Component
{
    use WithFileUploads;

    public $name, $email, $ponsel, $alamat;
    public $avatar;
    public $currentAvatar;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->ponsel = $user->ponsel ?? '';
        $this->alamat = $user->alamat ?? '';
        $this->currentAvatar = $user->avatar ?? 'mukaganteng.jpg';
    }

    public function updateProfile()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
            'ponsel' => 'nullable|string|max:15',
            'alamat' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $user = User::find(Auth::id());
        $user->name = $this->name;
        $user->email = $this->email;
        $user->ponsel = $this->ponsel;
        $user->alamat = $this->alamat;

        if ($this->avatar) {
            // Delete old avatar if exists (except default)
            if ($user->avatar && $user->avatar !== 'mukaganteng.jpg') {
                $oldPath = public_path('assets/img/' . $user->avatar);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Save new avatar
            $filename = time() . '_' . $this->avatar->getClientOriginalName();
            $this->avatar->storeAs('', $filename, 'avatar');
            $user->avatar = $filename;
            $this->currentAvatar = $filename;
        }

        $user->save();

        session()->flash('success', 'Profil berhasil diperbarui!');
        $this->reset(['avatar']);
    }

    public function render()
    {
        return view('livewire.profile-component');
    }
}
