<div>
<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">User Profile</div>
    <div class="ps-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">User Profile</li>
            </ol>
        </nav>
    </div>
    <div class="ms-auto">
        <div class="btn-group">
            <button type="button" class="btn btn-primary">Settings</button>
            <button type="button" class="btn btn-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown"> <span class="visually-hidden">Toggle Dropdown</span>
            </button>
            <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end"> <a class="dropdown-item" href="javascript:;">Action</a>
                <a class="dropdown-item" href="javascript:;">Another action</a>
                <a class="dropdown-item" href="javascript:;">Something else here</a>
                <div class="dropdown-divider"></div> <a class="dropdown-item" href="javascript:;">Separated link</a>
            </div>
        </div>
    </div>
</div>
<!--end breadcrumb-->
<div class="container">
    <div class="main-body">
        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center text-center">
                            @if($user->photos && is_array($user->photos) && count($user->photos) > 0)
                                <img src="{{ asset('storage/' . $user->photos[0]) }}" alt="{{ $user->name }}" class="rounded-circle p-1 bg-primary" width="110" style="height: 110px; object-fit: cover;">
                            @else
                                <img src="{{ asset('admin/images/user.jpeg') }}" alt="{{ $user->name }}" class="rounded-circle p-1 bg-primary" width="110">
                            @endif
                            <div class="mt-3">
                                <h4>{{ $user->name }}</h4>
                                @if($user->title)
                                    <p class="text-secondary mb-1">{{ $user->title }}</p>
                                @endif
                            </div>
                        </div>
                        <hr class="my-4" />
                        <ul class="list-group list-group-flush">
                            @if($companyDetails?->website)
                            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                <h6 class="mb-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-globe me-2 icon-inline">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="2" y1="12" x2="22" y2="12"></line>
                                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                                    </svg>Website</h6>
                                <span class="text-secondary">{{ $companyDetails->website }}</span>
                            </li>
                            @endif

                            @if($companyDetails?->twitter)
                            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                <h6 class="mb-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-twitter me-2 icon-inline text-info">
                                        <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                                    </svg>Twitter</h6>
                                <span class="text-secondary">{{ $companyDetails->twitter }}</span>
                            </li>
                            @endif

                            @if($companyDetails?->instagram)
                            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                <h6 class="mb-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-instagram me-2 icon-inline text-danger">
                                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                    </svg>Instagram</h6>
                                <span class="text-secondary">{{ $companyDetails->instagram }}</span>
                            </li>
                            @endif

                            @if($companyDetails?->facebook)
                            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                <h6 class="mb-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-facebook me-2 icon-inline text-primary">
                                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                                    </svg>Facebook</h6>
                                <span class="text-secondary">{{ $companyDetails->facebook }}</span>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-4">
                        @if(session()->has('success'))
                            <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
                                <i class="bx bx-check-circle fs-5"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        <form wire:submit="updateprofile" x-data="{ showPassword: false, showConfirm: false }">
                            {{-- Account details --}}
                            <h5 class="mb-1">Account details</h5>
                            <p class="text-secondary small mb-4">Update the contact information on your account.</p>

                            <div class="row mb-3">
                                <label for="profile-name" class="col-sm-3 col-form-label fw-semibold">Full Name</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bx bx-user"></i></span>
                                        <input type="text" id="profile-name" class="form-control" value="{{ $user->name }}" disabled>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="profile-email" class="col-sm-3 col-form-label fw-semibold">Email</label>
                                <div class="col-sm-9">
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                                        <input type="email" id="profile-email" wire:model="email"
                                               class="form-control @error('email') is-invalid @enderror"
                                               autocomplete="email">
                                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="profile-phone" class="col-sm-3 col-form-label fw-semibold">Phone</label>
                                <div class="col-sm-9">
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bx bx-phone"></i></span>
                                        <input type="tel" id="profile-phone" wire:model="phone"
                                               class="form-control @error('phone') is-invalid @enderror"
                                               autocomplete="tel">
                                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            {{-- Change password --}}
                            <h5 class="mb-1">Change password</h5>
                            <p class="text-secondary small mb-4">Leave both fields blank to keep your current password.</p>

                            <div class="row mb-3">
                                <label for="profile-password" class="col-sm-3 col-form-label fw-semibold">New Password</label>
                                <div class="col-sm-9">
                                    <div class="input-group has-validation">
                                        <span class="input-group-text"><i class="bx bx-lock-alt"></i></span>
                                        <input :type="showPassword ? 'text' : 'password'" id="profile-password" wire:model="password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               placeholder="At least 6 characters" autocomplete="new-password">
                                        <button type="button" class="btn btn-outline-secondary" @click="showPassword = !showPassword"
                                                :title="showPassword ? 'Hide password' : 'Show password'"
                                                :aria-label="showPassword ? 'Hide password' : 'Show password'">
                                            <i class="bx" :class="showPassword ? 'bx-hide' : 'bx-show'"></i>
                                        </button>
                                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="profile-password-confirmation" class="col-sm-3 col-form-label fw-semibold">Confirm Password</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bx bx-lock-alt"></i></span>
                                        <input :type="showConfirm ? 'text' : 'password'" id="profile-password-confirmation" wire:model="password_confirmation"
                                               class="form-control" placeholder="Re-enter new password" autocomplete="new-password">
                                        <button type="button" class="btn btn-outline-secondary" @click="showConfirm = !showConfirm"
                                                :title="showConfirm ? 'Hide password' : 'Show password'"
                                                :aria-label="showConfirm ? 'Hide password' : 'Show password'">
                                            <i class="bx" :class="showConfirm ? 'bx-hide' : 'bx-show'"></i>
                                        </button>
                                    </div>
                                    <div class="small mt-2" x-show="$wire.password_confirmation" x-cloak>
                                        <span x-show="$wire.password === $wire.password_confirmation" class="text-success">
                                            <i class="bx bx-check-circle"></i> Passwords match
                                        </span>
                                        <span x-show="$wire.password !== $wire.password_confirmation" class="text-danger">
                                            <i class="bx bx-x-circle"></i> Passwords do not match
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-9 offset-sm-3">
                                    <button type="submit" class="btn btn-primary px-4" wire:loading.attr="disabled" wire:target="updateprofile">
                                        <span wire:loading.remove wire:target="updateprofile"><i class="bx bx-save me-1"></i> Save Changes</span>
                                        <span wire:loading wire:target="updateprofile">
                                            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="d-flex align-items-center mb-3">Performance Status</h5>
                                <p>Task Completed</p>
                                <div class="progress mb-3" style="height: 5px">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: 80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <p>Goals Targeted</p>
                                <div class="progress mb-3" style="height: 5px">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: 72%" aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <p>Overall Progress</p>
                                <div class="progress mb-3" style="height: 5px">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: 89%" aria-valuenow="89" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <p>General Performance</p>
                                <div class="progress mb-3" style="height: 5px">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 55%" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                               
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>[x-cloak] { display: none !important; }</style>
</div>