@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="row g-4">

    {{-- LEFT: Profile Summary Card --}}
    <div class="col-lg-4">
        <div class="card p-4 text-center h-100">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                 style="width:88px;height:88px;background:linear-gradient(135deg,#FF6A00,#FFC107);color:#fff;font-size:2.2rem;font-weight:800;font-family:'Poppins';box-shadow:0 8px 20px rgba(255,106,0,0.25);">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <h4 class="fw-bold mb-1">{{ auth()->user()->name }}</h4>
            <p class="text-muted small mb-3">{{ auth()->user()->email }}</p>

            <div class="d-flex justify-content-center gap-2 mb-3 flex-wrap">
                @php
                    $roleColor = [
                        'seeker' => 'background:#FFF4E8;color:#E65C00;',
                        'owner'  => 'background:#FFC107;color:#1F2937;',
                        'admin'  => 'background:#FF6A00;color:#fff;',
                    ][auth()->user()->role] ?? 'background:#eee;color:#333;';
                @endphp
                <span class="badge" style="{{ $roleColor }}">{{ ucfirst(auth()->user()->role) }}</span>
                <span class="badge bg-{{ auth()->user()->status === 'active' ? 'success' : 'danger' }}">
                    {{ ucfirst(auth()->user()->status) }}
                </span>
            </div>

            <hr>

            <div class="text-start small">
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted">📞 Phone</span>
                    <strong>{{ auth()->user()->phone ?: 'Not set' }}</strong>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted">👤 Role</span>
                    <strong>{{ ucfirst(auth()->user()->role) }}</strong>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted">📅 Joined</span>
                    <strong>{{ auth()->user()->created_at?->format('M Y') }}</strong>
                </div>
            </div>

            <hr>

            {{-- Quick links --}}
            <div class="d-grid gap-2">
                @if(auth()->user()->isSeeker())
                    <a href="{{ route('seeker.visits') }}" class="btn btn-outline-primary btn-sm">My Visit Requests</a>
                    <a href="{{ route('seeker.saved') }}" class="btn btn-outline-primary btn-sm">Saved & Compare</a>
                @endif
                @if(auth()->user()->isOwner())
                    <a href="{{ route('owner.listings.index') }}" class="btn btn-outline-primary btn-sm">My Listings</a>
                    <a href="{{ route('owner.requests') }}" class="btn btn-outline-primary btn-sm">Incoming Requests</a>
                @endif
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm">Admin Dashboard</a>
                @endif
            </div>
        </div>
    </div>

    {{-- RIGHT: Forms --}}
    <div class="col-lg-8">

        {{-- Success Messages --}}
        @if(session('status') === 'profile-updated')
            <div class="alert alert-success shadow-sm">✅ Profile updated successfully.</div>
        @endif
        @if(session('status') === 'password-updated')
            <div class="alert alert-success shadow-sm">✅ Password updated successfully.</div>
        @endif

        {{-- 1. Update Profile Information --}}
        <div class="card p-4 mb-4">
            <h5 class="fw-bold mb-1">Profile Information</h5>
            <p class="text-muted small mb-3">Update your name, email address and phone number.</p>

            <form method="POST" action="{{ route('profile.update') }}" class="row g-3">
                @csrf
                @method('patch')

                <div class="col-md-6">
                    <label class="form-label" for="name">Name</label>
                    <input id="name" name="name" type="text"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="phone">Phone</label>
                    <input id="phone" name="phone" type="text"
                           class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $user->phone) }}" required placeholder="07XXXXXXXX">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label" for="email">Email</label>
                    <input id="email" name="email" type="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                </div>
            </form>
        </div>

        {{-- 2. Update Password --}}
        <div class="card p-4 mb-4">
            <h5 class="fw-bold mb-1">Update Password</h5>
            <p class="text-muted small mb-3">Ensure your account is using a long, random password to stay secure.</p>

            <form method="POST" action="{{ route('password.update') }}" class="row g-3">
                @csrf
                @method('put')

                <div class="col-12">
                    <label class="form-label" for="update_password_current_password">Current Password</label>
                    <div class="password-wrapper">
                        <input id="update_password_current_password" name="current_password" type="password"
                               class="form-control password-input @error('current_password', 'updatePassword') is-invalid @enderror"
                               autocomplete="current-password">
                        <button type="button" class="password-toggle" onclick="togglePassword('update_password_current_password', this)">Show</button>
                    </div>
                    @error('current_password', 'updatePassword')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="update_password_password">New Password</label>
                    <div class="password-wrapper">
                        <input id="update_password_password" name="password" type="password"
                               class="form-control password-input @error('password', 'updatePassword') is-invalid @enderror"
                               autocomplete="new-password">
                        <button type="button" class="password-toggle" onclick="togglePassword('update_password_password', this)">Show</button>
                    </div>
                    @error('password', 'updatePassword')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="update_password_password_confirmation">Confirm Password</label>
                    <div class="password-wrapper">
                        <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                               class="form-control password-input"
                               autocomplete="new-password">
                        <button type="button" class="password-toggle" onclick="togglePassword('update_password_password_confirmation', this)">Show</button>
                    </div>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary px-4">Update Password</button>
                </div>
            </form>
        </div>

        {{-- 3. Delete Account --}}
        <div class="card p-4" style="border-color:#FECACA;">
            <h5 class="fw-bold text-danger mb-1">Delete Account</h5>
            <p class="text-muted small mb-3">
                Once your account is deleted, all of its resources and data will be permanently deleted.
            </p>

            <div>
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                    Delete Account
                </button>
            </div>
        </div>

    </div>
</div>

{{-- Delete Account Modal --}}
<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('profile.destroy') }}" class="modal-content" style="border-radius:16px;">
            @csrf
            @method('delete')

            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-danger">Delete Account?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p class="small text-muted mb-3">
                    This action is permanent. Enter your password to confirm you want to delete your account.
                </p>

                <div class="password-wrapper">
                    <input id="delete_account_password" name="password" type="password"
                           class="form-control password-input @if($errors->userDeletion->has('password')) is-invalid @endif"
                           placeholder="Enter your password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword('delete_account_password', this)">Show</button>
                </div>

                @if($errors->userDeletion->has('password'))
                    <div class="text-danger small mt-1">{{ $errors->userDeletion->first('password') }}</div>
                @endif
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Yes, Delete Account</button>
            </div>
        </form>
    </div>
</div>
@endsection