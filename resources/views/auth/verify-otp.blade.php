@extends('layouts.auth')
@section('title', __('app.auth.verify_otp_title'))
@section('content')

{{-- Icon + heading --}}
<div class="text-center mb-6">
    <div class="inline-flex items-center justify-center w-12 h-12 bg-indigo-100 rounded-2xl mb-3">
        <i class="fas fa-shield-alt text-indigo-600 text-xl"></i>
    </div>
    <h2 class="text-xl font-bold text-gray-900">{{ __('app.auth.verify_otp_title') }}</h2>
    <p class="text-sm text-gray-500 mt-1 leading-relaxed">
        {{ __('app.auth.verify_otp_desc') }}
        <span class="font-semibold text-gray-700 break-all">{{ $email }}</span>
    </p>
</div>

{{-- OTP sent confirmation --}}
@if(session('otp_sent'))
<div class="flex items-center gap-2 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-5 text-sm">
    <i class="fas fa-check-circle text-green-500 shrink-0"></i>
    <span>{{ __('messages.otp_sent') }}</span>
</div>
@endif

<form method="POST" action="{{ route('password.otp.verify') }}" id="otpForm" class="space-y-5">
    @csrf
    <input type="hidden" name="email" value="{{ $email }}">
    <input type="hidden" name="otp" id="otp-combined">

    {{-- 6-digit boxes --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-3 text-center">
            {{ __('app.auth.enter_otp') }}
        </label>
        <div class="flex justify-center gap-2">
            @for($i = 0; $i < 6; $i++)
            <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]"
                class="otp-digit w-11 h-12 text-center text-xl font-bold
                       border-2 border-gray-300 rounded-xl
                       focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200
                       transition-all duration-150
                       @error('otp') border-red-400 @enderror"
                autocomplete="off">
            @endfor
        </div>
        @error('otp')
        <p class="text-xs text-red-500 mt-2 text-center">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit"
        class="w-full bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold py-2.5 rounded-xl transition text-sm shadow-sm">
        {{ __('app.auth.verify_otp') }}
    </button>
</form>

{{-- Resend --}}
<p class="text-center text-sm text-gray-500 mt-4">
    {{ __('app.auth.didnt_receive_otp') }}
    <a href="{{ route('password.forgot.form') }}" class="text-indigo-600 font-medium hover:underline ml-1">
        {{ __('app.auth.resend_otp') }}
    </a>
</p>

<p class="text-center text-sm text-gray-500 mt-2">
    <a href="{{ route('login') }}" class="text-indigo-600 font-medium hover:underline">
        <i class="fas fa-arrow-left text-xs mr-1"></i>{{ __('app.auth.back_to_login') }}
    </a>
</p>

@push('scripts')
<script>
(function () {
    const boxes   = Array.from(document.querySelectorAll('.otp-digit'));
    const hidden  = document.getElementById('otp-combined');
    const form    = document.getElementById('otpForm');

    function sync() {
        hidden.value = boxes.map(b => b.value).join('');
    }

    boxes.forEach(function(box, i) {
        // Only allow digits
        box.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(-1);
            sync();
            if (this.value && i < boxes.length - 1) {
                boxes[i + 1].focus();
            }
            // Auto-submit when all 6 filled
            if (hidden.value.length === 6) {
                form.submit();
            }
        });

        // Backspace: clear current or go back
        box.addEventListener('keydown', function (e) {
            if (e.key === 'Backspace') {
                if (this.value) {
                    this.value = '';
                    sync();
                } else if (i > 0) {
                    boxes[i - 1].focus();
                    boxes[i - 1].value = '';
                    sync();
                }
                e.preventDefault();
            }
            // Arrow keys
            if (e.key === 'ArrowLeft' && i > 0)  { boxes[i - 1].focus(); e.preventDefault(); }
            if (e.key === 'ArrowRight' && i < 5) { boxes[i + 1].focus(); e.preventDefault(); }
        });

        // Paste full OTP
        box.addEventListener('paste', function (e) {
            e.preventDefault();
            const digits = (e.clipboardData || window.clipboardData)
                .getData('text').replace(/\D/g, '').slice(0, 6);
            digits.split('').forEach(function(ch, idx) {
                if (boxes[idx]) boxes[idx].value = ch;
            });
            sync();
            const focusIdx = Math.min(digits.length, 5);
            boxes[focusIdx].focus();
            if (hidden.value.length === 6) form.submit();
        });
    });

    // Focus first box on load
    boxes[0].focus();
})();
</script>
@endpush
@endsection
