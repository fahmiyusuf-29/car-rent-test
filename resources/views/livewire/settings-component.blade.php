<div>
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-8">
                <div class="bg-light rounded h-100 p-4">
                    @if (session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session()->has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fa fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <h6 class="mb-4">Settings - Change Password</h6>

                    <form wire:submit.prevent="changePassword">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <div class="input-group">
                                <input type="{{ $show_current ? 'text' : 'password' }}"
                                       class="form-control"
                                       id="current_password"
                                       wire:model="current_password"
                                       required>
                                <button class="btn btn-outline-secondary"
                                        type="button"
                                        wire:click="$toggle('show_current')">
                                    <i class="fa fa-eye{{ $show_current ? '-slash' : '' }}"></i>
                                </button>
                            </div>
                            @error('current_password') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">Password Baru</label>
                            <div class="input-group">
                                <input type="{{ $show_new ? 'text' : 'password' }}"
                                       class="form-control"
                                       id="new_password"
                                       wire:model="new_password"
                                       required>
                                <button class="btn btn-outline-secondary"
                                        type="button"
                                        wire:click="$toggle('show_new')">
                                    <i class="fa fa-eye{{ $show_new ? '-slash' : '' }}"></i>
                                </button>
                            </div>
                            <small class="text-muted">Minimal 8 karakter</small>
                            @error('new_password') <span class="text-danger small d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <div class="input-group">
                                <input type="{{ $show_confirm ? 'text' : 'password' }}"
                                       class="form-control"
                                       id="new_password_confirmation"
                                       wire:model="new_password_confirmation"
                                       required>
                                <button class="btn btn-outline-secondary"
                                        type="button"
                                        wire:click="$toggle('show_confirm')">
                                    <i class="fa fa-eye{{ $show_confirm ? '-slash' : '' }}"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-key me-2"></i>Change Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info Section -->
            <div class="col-sm-12 col-xl-4">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Password Requirements</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fa fa-check-circle text-success me-2"></i>
                            Minimal 8 karakter
                        </li>
                        <li class="mb-2">
                            <i class="fa fa-check-circle text-success me-2"></i>
                            Gunakan kombinasi huruf dan angka
                        </li>
                        <li class="mb-2">
                            <i class="fa fa-check-circle text-success me-2"></i>
                            Hindari password yang mudah ditebak
                        </li>
                    </ul>

                    <div class="alert alert-info mt-4" role="alert">
                        <i class="fa fa-info-circle me-2"></i>
                        <strong>Tips:</strong> Gunakan password yang berbeda untuk setiap akun Anda.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
