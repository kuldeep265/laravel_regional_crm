@extends('layouts.auth')
@section('title', __('app.auth.reset_password'))
@section('content')

{{-- Icon + heading --}}
<div class="text-center mb-6">
    <div class="inline-flex items-center justify-center w-12 h-12 bg-green-100 rounded-2xl mb-3">
        <i class="fas fa-lock text-green-600 text-xl"></i>
    </div>
    <h2 class="text-xl font-bold text-gray-900">{{ __('app.auth.reset_password') }}</h2>
    <p class="text-sm text-gray-500 mt-1">{{ __('app.auth.reset_password_desc') }}</p>
</div>

<form method="POST" action="{{ route('password.reset') }}" class="space-y-4">
    @csrf

    {{-- New Password --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            {{ __('app.auth.new_password') }}
        </label>
        <div class="relative">
            <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 pointer-events-none">
                <i class="fas fa-lock text-sm"></i>
            </span>
            <input type="password" name="password" id="newPassword" required minlength="8"
                class="w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-xl text-sm
                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent
                       @error('password') border-red-400 @enderror"
                placeholder="••••••••">
            <button type="button" onclick="togglePwd('newPassword','eye1')"
                class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600">
                <i id="eye1" class="fas fa-eye text-sm"></i>
            </button>
        </div>
        @error('password')
        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
        <p class="text-xs text-gray-400 mt-1">{{ __('app.auth.password_min') }}</p>
    </div>

    {{-- Confirm Password --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            {{ __('app.auth.confirm_password') }}
        </label>
        <div class="relative">
            <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 pointer-events-none">
                <i class="fas fa-lock text-sm"></i>
            </span>
            <input type="password" name="password_confirmation" id="confirmPassword" required minlength="8"
                class="w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-xl text-sm
                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                placeholder="••••••••">
            <button type="button" onclick="togglePwd('confirmPassword','eye2')"
                class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600">
                <i id="eye2" class="fas fa-eye text-sm"></i>
            </button>
        </div>
    </div>

    <button type="submit"
        class="w-full bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold py-2.5 rounded-xl transition text-sm shadow-sm">
        {{ __('app.auth.reset_password') }}
    </button>
</form>

<p class="text-center text-sm text-gray-500 mt-5">
    <a href="{{ route('login') }}" class="text-indigo-600 font-medium hover:underline">
        <i class="fas fa-arrow-left text-xs mr-1"></i>{{ __('app.auth.back_to_login') }}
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
