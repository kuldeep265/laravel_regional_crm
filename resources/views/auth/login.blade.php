@extends('layouts.auth')
@section('title', __('app.auth.login'))
@section('content')

<h2 class="text-xl font-bold text-gray-900 mb-6 text-center">{{ __('app.auth.login') }}</h2>

<form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf

    {{-- Email --}}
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

    {{-- Password --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            {{ __('app.auth.password') }}
        </label>
        <div class="relative">
            <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 pointer-events-none">
                <i class="fas fa-lock text-sm"></i>
            </span>
            <input type="password" name="password" id="loginPassword" required
                class="w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-xl text-sm
                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                placeholder="••••••••">
            <button type="button" onclick="togglePwd('loginPassword','loginEye')"
                class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600">
                <i id="loginEye" class="fas fa-eye text-sm"></i>
            </button>
        </div>
    </div>

    {{-- Remember + Forgot --}}
    <div class="flex items-center justify-between">
        <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer select-none">
            <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
            {{ __('app.auth.remember_me') }}
        </label>
        <a href="{{ route('password.forgot.form') }}"
           class="text-sm text-indigo-600 hover:text-indigo-800 font-medium hover:underline">
            {{ __('app.auth.forgot_password') }}
        </a>
    </div>

    <button type="submit"
        class="w-full bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold py-2.5 rounded-xl transition text-sm shadow-sm">
        {{ __('app.auth.login') }}
    </button>
</form>

<p class="text-center text-sm text-gray-500 mt-5">
    {{ __('app.auth.no_account') }}
    <a href="{{ route('register') }}" class="text-indigo-600 font-medium hover:underline">
        {{ __('app.buttons.register') }}
    </a>
</p>

@push('scripts')
<script>
function togglePwd(fieldId, iconId) {
    const f = document.getElementById(fieldId);
    const i = document.getElementById(iconId);
    if (f.type === 'password') {
        f.type = 'text';
        i.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        f.type = 'password';
        i.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
@endpush
@endsection
