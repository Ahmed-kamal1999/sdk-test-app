@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8 pb-20">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">My Profile</h1>

    <!-- Profile Header -->
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <div class="flex items-center">
            <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center text-white text-2xl font-bold mr-6">
                JD
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">John Doe</h2>
                <p class="text-gray-500">Customer since January 2024</p>
                <span class="inline-block mt-2 bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">Verified</span>
            </div>
        </div>
    </div>

    <!-- Personal Information -->
    <div class="bg-white rounded-xl shadow mb-6">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold text-gray-900">Personal Information</h2>
        </div>
        <form id="profile-form" class="p-6 space-y-4">
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                    <input type="text" id="first_name" value="John"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                    <input type="text" id="last_name" value="Doe"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">National ID</label>
                <input type="text" value="1234567890" disabled
                       class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-gray-50 text-gray-500">
                <p class="text-xs text-gray-400 mt-1">National ID cannot be changed</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                <input type="date" id="dob" value="1990-01-15"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700">
                Save Changes
            </button>
        </form>
    </div>

    <!-- Contact Information -->
    <div class="bg-white rounded-xl shadow mb-6">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold text-gray-900">Contact Information</h2>
        </div>
        <div class="divide-y">
            <div class="p-4 flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900">Email Address</p>
                    <p class="text-sm text-gray-500" id="current-email">john.doe@example.com</p>
                </div>
                <button onclick="showEmailModal()" class="text-blue-600 hover:text-blue-700 font-medium">Change</button>
            </div>
            <div class="p-4 flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900">Phone Number</p>
                    <p class="text-sm text-gray-500" id="current-phone">+966 50 123 4567</p>
                </div>
                <button onclick="showPhoneModal()" class="text-blue-600 hover:text-blue-700 font-medium">Change</button>
            </div>
            <div class="p-4 flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900">Address</p>
                    <p class="text-sm text-gray-500">Riyadh, Saudi Arabia</p>
                </div>
                <button class="text-blue-600 hover:text-blue-700 font-medium">Update</button>
            </div>
        </div>
    </div>

    <!-- Danger Zone -->
    <div class="bg-white rounded-xl shadow border border-red-200">
        <div class="p-6 border-b border-red-200">
            <h2 class="text-lg font-bold text-red-600">Danger Zone</h2>
        </div>
        <div class="p-4 flex items-center justify-between">
            <div>
                <p class="font-medium text-gray-900">Close Account</p>
                <p class="text-sm text-gray-500">Permanently delete your account and all data</p>
            </div>
            <button class="text-red-600 hover:text-red-700 font-medium border border-red-300 px-4 py-2 rounded-lg hover:bg-red-50">
                Close Account
            </button>
        </div>
    </div>
</div>

<!-- Email Change Modal -->
<div id="email-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Change Email Address</h3>
        <form id="email-form" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Current Email</label>
                <input type="email" value="john.doe@example.com" disabled class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-gray-50">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">New Email Address</label>
                <input type="email" id="new_email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg" placeholder="Enter new email">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" id="email_password" required class="w-full px-4 py-3 border border-gray-300 rounded-lg" placeholder="Enter your password">
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="hideEmailModal()" class="px-4 py-2 border border-gray-300 rounded-lg">Cancel</button>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium">Update Email</button>
            </div>
        </form>
    </div>
</div>

<!-- Phone Change Modal -->
<div id="phone-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Change Phone Number</h3>
        <form id="phone-form" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Current Phone</label>
                <input type="tel" value="+966 50 123 4567" disabled class="w-full px-4 py-3 border border-gray-200 rounded-lg bg-gray-50">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">New Phone Number</label>
                <input type="tel" id="new_phone" required class="w-full px-4 py-3 border border-gray-300 rounded-lg" placeholder="+966 5X XXX XXXX">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" id="phone_password" required class="w-full px-4 py-3 border border-gray-300 rounded-lg" placeholder="Enter your password">
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="hidePhoneModal()" class="px-4 py-2 border border-gray-300 rounded-lg">Cancel</button>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium">Update Phone</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Check if user is logged in
    if (!localStorage.getItem('test_user')) {
        window.location.href = '{{ route("login") }}';
    }

    function showEmailModal() {
        document.getElementById('email-modal').classList.remove('hidden');
        trackEvent('email_change_start', {});
    }

    function hideEmailModal() {
        document.getElementById('email-modal').classList.add('hidden');
    }

    function showPhoneModal() {
        document.getElementById('phone-modal').classList.remove('hidden');
        trackEvent('phone_change_start', {});
    }

    function hidePhoneModal() {
        document.getElementById('phone-modal').classList.add('hidden');
    }

    document.getElementById('profile-form').addEventListener('submit', function(e) {
        e.preventDefault();
        trackEvent('profile_update', {
            first_name: document.getElementById('first_name').value,
            last_name: document.getElementById('last_name').value
        });
        alert('Profile updated successfully!');
    });

    document.getElementById('email-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const newEmail = document.getElementById('new_email').value;

        // Track email change with SDK
        if (typeof FraudProtection !== 'undefined') {
            await FraudProtection.trackEmailChange({
                new_email: newEmail
            });
        }

        document.getElementById('current-email').textContent = newEmail;
        alert('Email changed successfully! Verification email sent.');
        hideEmailModal();
    });

    document.getElementById('phone-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const newPhone = document.getElementById('new_phone').value;

        // Track phone change with SDK
        if (typeof FraudProtection !== 'undefined') {
            await FraudProtection.trackPhoneChange({
                new_phone: newPhone
            });
        }

        document.getElementById('current-phone').textContent = newPhone;
        alert('Phone number changed successfully! Verification SMS sent.');
        hidePhoneModal();
    });
</script>
@endsection
