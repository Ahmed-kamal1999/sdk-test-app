@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-900 to-blue-700 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white">SecureBank</h1>
            <p class="text-blue-200 mt-2">Sign in to your account</p>
        </div>

        <div class="bg-white rounded-xl shadow-2xl p-8">
            <form id="login-form" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" id="email" name="email" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="you@example.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" id="password" name="password" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Enter your password">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" class="w-4 h-4 text-blue-600 border-gray-300 rounded">
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>
                    <a href="#" class="text-sm text-blue-600 hover:underline">Forgot password?</a>
                </div>

                <button type="submit" id="login-btn"
                        class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition">
                    Sign In
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-600">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-blue-600 font-medium hover:underline">Register</a>
                </p>
            </div>
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('home') }}" class="text-blue-200 hover:text-white text-sm">Back to Home</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('login-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const btn = document.getElementById('login-btn');

        btn.disabled = true;
        btn.textContent = 'Signing in...';

        // Track login attempt with SDK
        if (typeof FraudProtection !== 'undefined') {
            await FraudProtection.trackLogin({
                email: email,
                method: 'password'
            });

            // Set user ID
            FraudProtection.setUserId(email);
        }

        // Store user in localStorage (simulated auth)
        localStorage.setItem('test_user', email);

        // Simulate API call delay
        setTimeout(() => {
            // Redirect to dashboard
            window.location.href = '{{ route("dashboard") }}';
        }, 1000);
    });

    // Track form interactions
    document.getElementById('email').addEventListener('focus', () => trackEvent('form_focus', { field: 'email' }));
    document.getElementById('password').addEventListener('focus', () => trackEvent('form_focus', { field: 'password' }));
</script>
@endsection
