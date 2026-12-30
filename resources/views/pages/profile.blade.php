@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<h1 class="h4 mb-4">My Profile</h1>

@if (session('status'))
    <div class="alert alert-success">Your changes have been saved.</div>
@endif

@foreach ([$errors->updateProfileInformation, $errors->updatePassword] as $bag)
    @if ($bag->any())
        <div class="alert alert-danger">{{ $bag->first() }}</div>
    @endif
@endforeach

<div class="row g-4">
    <div class="col-lg-6">
        <form method="POST" action="{{ route('user-profile-information.update') }}" class="card card-body">
            @csrf @method('PUT')
            <h2 class="h6">Account details</h2>
            <label class="form-label" for="name">Name</label>
            <input class="form-control mb-3" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required>
            <label class="form-label" for="email">Email</label>
            <input class="form-control mb-3" id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
            <button class="btn btn-primary align-self-start">Save details</button>
        </form>
    </div>
    <div class="col-lg-6">
        <form method="POST" action="{{ route('user-password.update') }}" class="card card-body">
            @csrf @method('PUT')
            <h2 class="h6">Change password</h2>
            @foreach (['current_password' => 'Current password', 'password' => 'New password', 'password_confirmation' => 'Confirm new password'] as $field => $label)
                <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                <input class="form-control mb-3" id="{{ $field }}" type="password" name="{{ $field }}" required>
            @endforeach
            <button class="btn btn-primary align-self-start">Change password</button>
        </form>
    </div>
</div>
@endsection
