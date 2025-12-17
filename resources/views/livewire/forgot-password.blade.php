<div class="container-fluid position-relative bg-white d-flex p-0">
        <!-- Forgot Password Start -->
        <div class="container-fluid">
            <div class="row h-100 align-items-center justify-content-center" style="min-height: 100vh;">
                <div class="col-12 col-sm-8 col-md-6 col-lg-5 col-xl-4">
                    <div class="bg-light rounded p-4 p-sm-5 my-4 mx-3">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <a href="{{ route('login') }}" class="">
                                <h3 class="text-primary">Rent Car</h3>
                            </a>
                            <h3>Reset Password</h3>
                        </div>

                        @if (session()->has('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if($step == 1)
                            <!-- Step 1: Enter Email -->
                            <p class="text-muted mb-4">Masukkan email Anda untuk mereset password</p>

                            <form wire:submit.prevent="verifyEmail">
                                <div class="form-floating mb-3">
                                    <input type="email" class="form-control" wire:model="email" id="floatingInput" placeholder="name@example.com" required>
                                    <label for="floatingInput">Email address</label>
                                </div>
                                @error('email') <span class="text-danger small">{{ $message }}</span> @enderror

                                <button type="submit" class="btn btn-primary py-3 w-100 mb-3">Verify Email</button>
                                <p class="text-center mb-0">
                                    <a href="{{ route('login') }}" class="text-primary">Back to Login</a>
                                </p>
                            </form>
                        @else
                            <!-- Step 2: Enter New Password -->
                            <div class="alert alert-info mb-3">
                                <i class="fa fa-check-circle me-2"></i>Email verified: <strong>{{ $email }}</strong>
                            </div>

                            <form wire:submit.prevent="resetPassword">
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

                                <div class="mb-4">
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

                                <button type="submit" class="btn btn-primary py-3 w-100 mb-3">Reset Password</button>
                                <p class="text-center mb-0">
                                    <a href="{{ route('login') }}" class="text-primary">Back to Login</a>
                                </p>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <!-- Forgot Password End -->
    </div>
</div>
