@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
<div class="card shadow-sm"><div class="card-body p-4">
<h1 class="h3 mb-4">Login</h1>
@if ($errors->any())
<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<form action="{{ route('login') }}" method="POST">
@csrf
<div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" type="email" name="email" id="email" value="{{ old('email') }}" required></div>
<div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" type="password" name="password" id="password" required></div>
<button class="btn btn-primary" type="submit">Login</button>
<a class="ms-3" href="{{ route('register') }}">Register</a>
</form></div></div></div></div>
@endsection
