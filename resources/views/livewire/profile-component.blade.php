<div>
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    @if (session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <h6 class="mb-4">My Profile</h6>

                    <form wire:submit.prevent="updateProfile">
                        <div class="row">
                            <!-- Avatar Section -->
                            <div class="col-md-4 text-center mb-4">
                                <div class="mb-3">
                                    <img src="{{ asset('assets/img/' . $currentAvatar) }}"
                                         class="rounded-circle mb-3"
                                         style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #0d6efd;"
                                         alt="Avatar">
                                </div>
                                <div class="mb-3">
                                    <label for="avatar" class="form-label">Change Avatar</label>
                                    <input type="file" class="form-control" id="avatar" wire:model="avatar" accept="image/*">
                                    @error('avatar') <span class="text-danger small">{{ $message }}</span> @enderror

                                    @if($avatar)
                                        <div class="mt-2">
                                            <img src="{{ $avatar->temporaryUrl() }}"
                                                 class="rounded-circle"
                                                 style="width: 100px; height: 100px; object-fit: cover;">
                                            <p class="text-success small mt-1">Preview gambar baru</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Profile Form -->
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" id="name" wire:model="name" required>
                                        @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" wire:model="email" required>
                                        @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="ponsel" class="form-label">No. Telepon</label>
                                        <input type="text" class="form-control" id="ponsel" wire:model="ponsel" placeholder="08123456789">
                                        @error('ponsel') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="role" class="form-label">Role</label>
                                        <input type="text" class="form-control" value="{{ auth()->user()->role }}" disabled>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="alamat" class="form-label">Alamat</label>
                                        <textarea class="form-control" id="alamat" wire:model="alamat" rows="3" placeholder="Alamat lengkap..."></textarea>
                                        @error('alamat') <span class="text-danger small">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa fa-save me-2"></i>Update Profile
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
