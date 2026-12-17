
@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="flex justify-center py-8 sm:py-16">

    <div class="w-full max-w-md bg-white
                rounded-xl border border-gray-200
                shadow-sm p-6 sm:p-8">

        <h1 class="text-2xl font-bold mb-2">
            Login
        </h1>

        <p class="text-sm text-gray-500 mb-6">
            Sign in to your Training Institute account.
        </p>

        <form action="{{ route('login') }}" method="POST">

            @csrf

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

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700
                           text-white font-medium rounded-md
                           py-2.5 cursor-pointer">

                Login

            </button>

        </form>

        <p class="text-sm text-gray-600 text-center mt-5">

            Don't have an account?

            <a href="{{ route('register') }}"
               class="text-blue-600 hover:underline font-medium">
                Register
            </a>

        </p>

    </div>

</div>

@endsection
