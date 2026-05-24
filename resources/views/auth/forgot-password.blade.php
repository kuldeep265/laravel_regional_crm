@extends('layouts.auth')
@section('title', __('app.auth.forgot_password_title'))
@section('content')

{{-- Icon + heading --}}
<div class="text-center mb-6">
    <div class="inline-flex items-center justify-center w-12 h-12 bg-indigo-100 rounded-2xl mb-3">
        <i class="fas fa-key text-indigo-600 text-xl"></i>
    </div>
    <h2 class="text-xl font-bold text-gray-900">{{ __('app.auth.forgot_password_title') }}</h2>
    <p class="text-sm text-gray-500 mt-1 leading-relaxed">{{ __('app.auth.forgot_password_desc') }}</p>
</div>

<form method="POST" action="{{ route('password.forgot') }}" class="space-y-4">
    @csrf

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            {{ __('app.auth.email') }}
        </label>
        <div class="relative">
            <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 pointer-events-none">
                <i class="fas fa-envelope text-sm"></i>
            </span>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl text-sm
                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                       @error('email') border-red-400 @enderror"
                placeholder="you@example.com">
        </div>
        @error('email')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit"
        class="w-full bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold py-2.5 rounded-xl transition text-sm shadow-sm flex items-center justify-center gap-2">
        <i class="fas fa-paper-plane text-sm"></i>
        {{ __('app.auth.send_reset_link') }}
    </button>
</form>

<p class="text-center text-sm text-gray-500 mt-5">
    <a href="{{ route('login') }}" class="text-indigo-600 font-medium hover:underline">
        <i class="fas fa-arrow-left text-xs mr-1"></i>{{ __('app.auth.back_to_login') }}
    </a>
</p>

@endsection
