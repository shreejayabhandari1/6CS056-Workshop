
@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="flex justify-center py-8 sm:py-12">

    <div class="w-full max-w-md bg-white
                rounded-xl border border-gray-200
                shadow-sm p-6 sm:p-8">

        <h1 class="text-2xl font-bold mb-2">
            Register
        </h1>

        <p class="text-sm text-gray-500 mb-6">
            Create your Training Institute account.
        </p>

        <form action="{{ route('register') }}" method="POST">

            @csrf

            <x-form-input
                name="name"
                label="Name"
                required
            />

            <x-form-input
                name="email"
                label="Email"
                type="email"
                required
            />

            <x-form-input
                name="password"
                label="Password"
                type="password"
                required
            />

            <x-form-input
                name="password_confirmation"
                label="Confirm password"
                type="password"
                required
            />

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700
                           text-white font-medium rounded-md
                           py-2.5 cursor-pointer">

                Register

            </button>

        </form>

        <p class="text-sm text-gray-600 text-center mt-5">

            Already have an account?

            <a href="{{ route('login') }}"
               class="text-blue-600 hover:underline font-medium">
                Login
            </a>

        </p>

    </div>

</div>

@endsection
