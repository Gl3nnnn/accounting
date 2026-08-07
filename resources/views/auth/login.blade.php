@extends('layouts.default')

@section('hide_global_flash', true)

@section('content')
<style>
    .auth-page {
        position: relative;
        display: grid;
        min-height: 100vh;
        place-items: center;
        overflow: hidden;
        padding: clamp(1rem, 2.6vh, 1.5rem);
        background:
            radial-gradient(circle at 50% 45%, rgba(255, 255, 255, .82), transparent 18rem),
            radial-gradient(circle at 18% 18%, rgba(14, 165, 233, .18), transparent 21rem),
            radial-gradient(circle at 82% 24%, rgba(29, 78, 216, .13), transparent 25rem),
            radial-gradient(circle at 50% 98%, rgba(8, 47, 73, .11), transparent 27rem),
            linear-gradient(135deg, #f8fbff 0%, #eef7ff 46%, #ffffff 100%);
        isolation: isolate;
        animation: authPageIn .35s ease-out both;
    }

    .auth-page::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -2;
        background-image:
            linear-gradient(rgba(8, 47, 73, .014) 1px, transparent 1px),
            linear-gradient(90deg, rgba(8, 47, 73, .014) 1px, transparent 1px),
            linear-gradient(135deg, rgba(14, 165, 233, .045), transparent 38%),
            linear-gradient(315deg, rgba(15, 23, 42, .035), transparent 34%);
        background-size: 44px 44px, 44px 44px, 100% 100%, 100% 100%;
        mask-image: radial-gradient(circle at center, rgba(0, 0, 0, .9) 0%, transparent 82%);
    }

    .auth-page::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        pointer-events: none;
        background:
            linear-gradient(115deg, transparent 0 22%, rgba(255, 255, 255, .35) 22.2% 22.6%, transparent 22.8% 100%),
            linear-gradient(65deg, transparent 0 67%, rgba(2, 132, 199, .08) 67.2% 67.6%, transparent 67.8% 100%),
            radial-gradient(ellipse at center, transparent 0%, transparent 52%, rgba(8, 47, 73, .10) 100%);
    }

    .auth-card {
        width: min(100%, 28.75rem);
        border: 1px solid rgba(148, 163, 184, .26);
        border-radius: 18px;
        background: rgba(255, 255, 255, .92);
        box-shadow:
            0 34px 90px rgba(8, 47, 73, .14),
            0 18px 42px rgba(15, 23, 42, .08),
            0 2px 8px rgba(15, 23, 42, .04),
            inset 0 1px 0 rgba(255, 255, 255, .86);
        backdrop-filter: blur(24px);
        animation: authCardIn .45s cubic-bezier(.16, 1, .3, 1) both;
    }

    .field-icon {
        display: grid;
        height: 2.125rem;
        width: 2.125rem;
        flex: 0 0 auto;
        place-items: center;
        border: 1px solid rgba(186, 230, 253, .70);
        border-radius: 10px;
        background: linear-gradient(180deg, rgba(240, 249, 255, .95), rgba(255, 255, 255, .88));
        color: #075985;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .85);
    }

    .auth-field {
        min-height: 3.45rem;
        border: 1px solid rgba(125, 211, 252, .64);
        border-radius: 14px;
        background: rgba(255, 255, 255, .90);
        box-shadow: 0 1px 2px rgba(15, 23, 42, .035), inset 0 1px 0 rgba(255, 255, 255, .78);
        transition: border-color .16s ease, box-shadow .16s ease, background-color .16s ease, transform .16s ease;
    }

    .auth-field:focus-within {
        border-color: rgba(2, 132, 199, .72);
        background: #ffffff;
        box-shadow:
            0 0 0 4px rgba(14, 165, 233, .10),
            0 0 24px rgba(14, 165, 233, .12),
            0 12px 26px rgba(15, 23, 42, .06);
        transform: translateY(-1px);
    }

    .auth-field input:-webkit-autofill {
        -webkit-text-fill-color: #0f172a;
        box-shadow: 0 0 0 1000px #ffffff inset;
        transition: background-color 9999s ease-in-out 0s;
    }

    .auth-alert {
        border-left: 4px solid #e11d48;
    }

    .auth-submit {
        min-height: 3.35rem;
        border: 1px solid rgba(3, 105, 161, .92) !important;
        border-radius: 14px !important;
        background:
            linear-gradient(180deg, rgba(255, 255, 255, .16), transparent 44%),
            linear-gradient(135deg, #061f3d 0%, #075985 43%, #0284c7 78%, #38bdf8 100%) !important;
        box-shadow:
            0 19px 36px rgba(3, 105, 161, .31),
            0 7px 16px rgba(8, 47, 73, .16),
            inset 0 1px 0 rgba(255, 255, 255, .24) !important;
        color: #ffffff !important;
        font-weight: 850;
        letter-spacing: 0;
        transition: transform .16s ease, box-shadow .16s ease, filter .16s ease;
    }

    .auth-submit:hover {
        filter: saturate(1.08) brightness(1.04);
        transform: translateY(-2px);
        box-shadow:
            0 24px 44px rgba(3, 105, 161, .36),
            0 10px 20px rgba(8, 47, 73, .18),
            inset 0 1px 0 rgba(255, 255, 255, .28) !important;
    }

    .auth-submit:active {
        transform: translateY(0);
        box-shadow: 0 10px 20px rgba(3, 105, 161, .24) !important;
    }

    .auth-submit svg {
        transition: transform .16s ease;
    }

    .auth-submit:hover svg {
        transform: translateX(2px);
    }

    .auth-submit.is-loading {
        cursor: wait;
        opacity: .92;
    }

    .auth-submit.is-loading .auth-spinner {
        display: inline-block;
    }

    @keyframes authPageIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes authCardIn {
        from { opacity: 0; transform: translateY(14px) scale(.985); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    @media (max-height: 740px) and (min-width: 641px) {
        .auth-card {
            width: min(100%, 27.25rem);
        }
    }

    @media (max-width: 480px) {
        .auth-page {
            align-items: stretch;
            padding: .75rem;
        }

        .auth-card {
            align-self: center;
        }
    }
</style>

<div class="auth-page">
    <section class="auth-card px-6 py-7 sm:px-8 sm:py-8" aria-labelledby="login-title">
        <div class="mb-6 text-center">
            <div class="mb-5 flex justify-center">
                <img src="{{ asset('img/logo.png') }}" alt="Compass Accounting Iloilo" class="h-12 w-auto object-contain">
            </div>
            <h1 id="login-title" class="text-3xl font-black tracking-tight text-sky-950">Welcome back</h1>
            <p class="mt-2 text-sm font-semibold leading-6 text-slate-600">Sign in to your accounting workspace.</p>
        </div>

        @if ($errors->any())
            <div class="auth-alert mb-5 rounded-xl border border-rose-200 bg-rose-50/95 px-4 py-3 text-sm font-semibold text-rose-800 shadow-sm" role="alert" aria-live="polite">
                <div class="flex gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 4.3 2.7 17.5A2 2 0 0 0 4.4 20h15.2a2 2 0 0 0 1.7-2.5L13.7 4.3a2 2 0 0 0-3.4 0z" />
                    </svg>
                    <ul class="space-y-1 text-left">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4" data-login-form>
            @csrf
            <div>
                <label for="login_name" class="mb-2 block text-sm font-extrabold text-sky-950">Username</label>
                <div class="auth-field flex items-center gap-3 px-4">
                    <span class="field-icon" aria-hidden="true">
                        <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0zM4.5 20.25a8.25 8.25 0 0 1 15 0" />
                        </svg>
                    </span>
                    <input type="text" name="login_name" id="login_name" value="{{ old('login_name') }}" autocomplete="username" class="min-w-0 flex-1 border-0 bg-transparent py-3 text-sm font-semibold text-slate-950 outline-none placeholder:text-slate-400" placeholder="Enter username" required autofocus>
                </div>
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-extrabold text-sky-950">Password</label>
                <div class="auth-field flex items-center gap-3 px-4">
                    <span class="field-icon" aria-hidden="true">
                        <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.5 10.5V7.75a4.5 4.5 0 0 0-9 0v2.75M6.75 10.5h10.5A1.75 1.75 0 0 1 19 12.25v6A1.75 1.75 0 0 1 17.25 20H6.75A1.75 1.75 0 0 1 5 18.25v-6a1.75 1.75 0 0 1 1.75-1.75z" />
                        </svg>
                    </span>
                    <input type="password" name="password" id="password" autocomplete="current-password" class="min-w-0 flex-1 border-0 bg-transparent py-3 text-sm font-semibold text-slate-950 outline-none placeholder:text-slate-400" placeholder="Enter password" required>
                    <button type="button" class="grid h-9 w-9 shrink-0 place-items-center rounded-lg text-slate-500 transition hover:bg-sky-50 hover:text-sky-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-400" data-password-toggle aria-label="Show password" aria-pressed="false">
                        <svg class="h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                        </svg>
                    </button>
                </div>
            </div>

            <label class="inline-flex items-center gap-3 text-sm font-bold text-slate-700">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-sky-300 text-sky-700 focus:ring-sky-300">
                Remember me
            </label>

            <button type="submit" class="auth-submit inline-flex w-full items-center justify-center gap-2 px-5 py-3 text-base" data-login-submit>
                <span class="auth-spinner hidden h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white" aria-hidden="true"></span>
                <svg class="h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3" />
                </svg>
                <span>Log In</span>
            </button>
        </form>

        <footer class="mt-6 border-t border-sky-100 pt-4 text-center">
            <p class="text-xs font-semibold text-slate-500">
                &copy; {{ now()->year }} Compass Accounting Iloilo
            </p>
        </footer>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const passwordInput = document.getElementById('password');
        const toggle = document.querySelector('[data-password-toggle]');
        const form = document.querySelector('[data-login-form]');
        const submit = document.querySelector('[data-login-submit]');

        if (toggle && passwordInput) {
            toggle.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
                toggle.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            });
        }

        if (form && submit) {
            form.addEventListener('submit', function () {
                submit.classList.add('is-loading');
                submit.disabled = true;
            });
        }
    });
</script>
@endsection
