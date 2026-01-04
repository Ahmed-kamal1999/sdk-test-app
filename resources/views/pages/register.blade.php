@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-900 to-blue-700 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white">SecureBank</h1>
            <p class="text-blue-200 mt-2">Create your account</p>
        </div>

        <div class="bg-white rounded-xl shadow-2xl p-8">
            <form id="register-form" class="space-y-5">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                        <input type="text" id="first_name" name="first_name" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="John">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                        <input type="text" id="last_name" name="last_name" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="Doe">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" id="email" name="email" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="you@example.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="+966 5XX XXX XXXX">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">National ID</label>
                    <input type="text" id="national_id" name="national_id" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="1XXXXXXXXX">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" id="password" name="password" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Create a strong password">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input type="password" id="password_confirm" name="password_confirm" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Confirm your password">
                </div>

                <div>
                    <label class="flex items-start">
                        <input type="checkbox" required class="w-4 h-4 mt-1 text-blue-600 border-gray-300 rounded">
                        <span class="ml-2 text-sm text-gray-600">
                            I agree to the <a href="#" class="text-blue-600 hover:underline">Terms of Service</a>
                            and <a href="#" class="text-blue-600 hover:underline">Privacy Policy</a>
                        </span>
                    </label>
                </div>

                <button type="submit" id="register-btn"
                        class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition">
                    Create Account
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-600">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-blue-600 font-medium hover:underline">Sign In</a>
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
    document.getElementById('register-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = {
            first_name: document.getElementById('first_name').value,
            last_name: document.getElementById('last_name').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            national_id: document.getElementById('national_id').value
        };

        const btn = document.getElementById('register-btn');
        btn.disabled = true;
        btn.textContent = 'Creating account...';

        // Track sign up with SDK
        if (typeof FraudProtection !== 'undefined') {
            await FraudProtection.trackSignUp({
                email: formData.email,
                phone: formData.phone,
                name: formData.first_name + ' ' + formData.last_name
            });

            // Set user ID
            FraudProtection.setUserId(formData.email);
        }

        // Store user in localStorage (simulated auth)
        localStorage.setItem('test_user', formData.email);

        // Simulate API call delay
        setTimeout(() => {
            // Redirect to dashboard
            window.location.href = '{{ route("dashboard") }}';
        }, 1500);
    });

    // Track form field interactions
    const fields = ['first_name', 'last_name', 'email', 'phone', 'national_id', 'password', 'password_confirm'];
    fields.forEach(field => {
        document.getElementById(field).addEventListener('focus', () => {
            trackEvent('form_focus', { field: field, form: 'register' });
        });
    });
</script>
@endsection
