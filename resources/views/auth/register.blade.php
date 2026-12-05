@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
<div class="card shadow-sm"><div class="card-body p-4">
<h1 class="h3 mb-4">Register</h1>
@if ($errors->any())
<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<form action="{{ route('register') }}" method="POST">
@csrf
<div class="mb-3"><label class="form-label" for="name">Name</label><input class="form-control" type="text" name="name" id="name" value="{{ old('name') }}" required></div>
<div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" type="email" name="email" id="email" value="{{ old('email') }}" required></div>
<div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" type="password" name="password" id="password" required></div>
<div class="mb-3"><label class="form-label" for="password_confirmation">Confirm password</label><input class="form-control" type="password" name="password_confirmation" id="password_confirmation" required></div>
<button class="btn btn-primary" type="submit">Register</button>
<a class="ms-3" href="{{ route('login') }}">Login</a>
</form></div></div></div></div>
@endsection
