@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
<div class="min-h-screen flex">
    <!-- Left Side - Product Info -->
    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-gray-100 to-gray-200 p-12 flex-col justify-between">
        <div>
            <div class="flex items-center space-x-2 mb-12">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <span class="text-gray-800 font-bold text-lg">SecureBank</span>
            </div>

            <h1 class="text-4xl font-bold text-gray-900 mb-4">Products</h1>
            <p class="text-gray-600 mb-12">SecureBank provides comprehensive protection for your finances with advanced fraud detection and real-time monitoring.</p>

            <div class="space-y-6">
                <div>
                    <h3 class="text-gray-800 font-semibold mb-1">Threat Intelligence</h3>
                    <p class="text-gray-500 text-sm">Real-time threat detection and prevention</p>
                </div>
                <div>
                    <h3 class="text-gray-800 font-semibold mb-1">Managed Security</h3>
                    <p class="text-gray-500 text-sm">24/7 security monitoring and response</p>
                </div>
                <div class="bg-white rounded-lg p-4 shadow-sm border-l-4 border-yellow-400">
                    <h3 class="text-gray-800 font-semibold mb-1">Fraud Protection</h3>
                    <p class="text-gray-500 text-sm">Detecting and preventing fraud in real-time</p>
                    <span class="inline-block mt-2 bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-1 rounded">ACTIVE</span>
                </div>
                <div>
                    <h3 class="text-gray-800 font-semibold mb-1">Digital Risk Protection</h3>
                    <p class="text-gray-500 text-sm">Comprehensive digital asset protection</p>
                </div>
            </div>
        </div>

        <!-- Dashboard Preview Image -->
        <div class="relative mt-8">
            <div class="bg-gray-900 rounded-xl p-4 shadow-2xl transform rotate-[-5deg] hover:rotate-0 transition-transform duration-500">
                <div class="flex items-center space-x-2 mb-3">
                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                    <span class="text-gray-400 text-xs ml-2">Real-time Analysis</span>
                </div>
                <div class="grid grid-cols-6 gap-1">
                    @for($i = 0; $i < 18; $i++)
                    <div class="h-8 bg-gradient-to-t from-blue-600 to-blue-400 rounded opacity-{{ rand(40, 100) }}" style="height: {{ rand(20, 60) }}px;"></div>
                    @endfor
                </div>
                <div class="flex justify-between mt-3 text-xs text-gray-500">
                    <span>Jan</span>
                    <span>Feb</span>
                    <span>Mar</span>
                    <span>Apr</span>
                    <span>May</span>
                    <span>Jun</span>
                </div>
            </div>
        </div>

        <div class="text-gray-400 text-xs mt-8">
            &copy; 2026 SecureBank. All rights reserved.
        </div>
    </div>

    <!-- Right Side - Login Form -->
    <div class="w-full lg:w-1/2 bg-gray-900 flex items-center justify-center p-8">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-white mb-2">Sign in</h2>
                <p class="text-gray-400">Please sign in using your organization SSO credentials.</p>
            </div>

            <form id="login-form" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                    <input type="email" id="email" name="email" required
                           class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="you@company.com">
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="block text-sm font-medium text-gray-300">Password</label>
                        <a href="#" class="text-sm text-blue-400 hover:text-blue-300">Forgot password?</a>
                    </div>
                    <input type="password" id="password" name="password" required
                           class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                           placeholder="Enter your password">
                </div>

                <button type="submit" id="login-btn"
                        class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-200">
                    Sign in
                </button>
            </form>

            <div class="relative my-8">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-700"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-gray-900 text-gray-400">or</span>
                </div>
            </div>

            <button type="button" onclick="signInWithSAML()"
                    class="w-full bg-gray-800 text-white py-3 rounded-lg font-semibold border border-gray-700 hover:bg-gray-700 transition duration-200">
                Sign in with SAML
            </button>

            <p class="mt-8 text-center text-gray-400 text-sm">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-blue-400 hover:text-blue-300 font-medium">Create account</a>
            </p>

            <div class="mt-8 text-center text-gray-500 text-xs">
                <p>+966 11 XXX XXXX &bull; support@securebank.sa</p>
            </div>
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
            window.location.href = '{{ route("dashboard") }}';
        }, 1000);
    });

    function signInWithSAML() {
        // Track SAML login attempt
        if (typeof FraudProtection !== 'undefined') {
            FraudProtection.trackEvent('saml_login_attempt', {
                method: 'saml'
            });
        }
        alert('SAML authentication would redirect to your identity provider.');
    }

    // Track form interactions
    document.getElementById('email').addEventListener('focus', () => trackEvent('form_focus', { field: 'email' }));
    document.getElementById('password').addEventListener('focus', () => trackEvent('form_focus', { field: 'password' }));
</script>
@endsection
