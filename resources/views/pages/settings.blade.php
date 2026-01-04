@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8 pb-20">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Settings</h1>

    <!-- Security Settings -->
    <div class="bg-white rounded-xl shadow mb-6">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold text-gray-900">Security</h2>
        </div>
        <div class="divide-y">
            <div class="p-4 flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900">Change Password</p>
                    <p class="text-sm text-gray-500">Update your account password</p>
                </div>
                <button onclick="showPasswordModal()" class="text-blue-600 hover:text-blue-700 font-medium">Change</button>
            </div>
            <div class="p-4 flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900">Two-Factor Authentication</p>
                    <p class="text-sm text-gray-500">Add an extra layer of security</p>
                </div>
                <button class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">Enabled</button>
            </div>
            <div class="p-4 flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900">Login Notifications</p>
                    <p class="text-sm text-gray-500">Get notified of new logins</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" checked class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>
        </div>
    </div>

    <!-- Transaction Limits -->
    <div class="bg-white rounded-xl shadow mb-6">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold text-gray-900">Transaction Limits</h2>
        </div>
        <div class="divide-y">
            <div class="p-4 flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900">Daily Transfer Limit</p>
                    <p class="text-sm text-gray-500">Current: SAR 100,000</p>
                </div>
                <button onclick="showLimitModal()" class="text-blue-600 hover:text-blue-700 font-medium">Increase</button>
            </div>
            <div class="p-4 flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900">International Transfer Limit</p>
                    <p class="text-sm text-gray-500">Current: SAR 50,000</p>
                </div>
                <button onclick="showLimitModal()" class="text-blue-600 hover:text-blue-700 font-medium">Increase</button>
            </div>
        </div>
    </div>

    <!-- Notifications -->
    <div class="bg-white rounded-xl shadow">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold text-gray-900">Notifications</h2>
        </div>
        <div class="divide-y">
            <div class="p-4 flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900">Email Notifications</p>
                    <p class="text-sm text-gray-500">Receive transaction alerts via email</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" checked class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>
            <div class="p-4 flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900">SMS Notifications</p>
                    <p class="text-sm text-gray-500">Receive transaction alerts via SMS</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" checked class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>
        </div>
    </div>
</div>

<!-- Password Change Modal -->
<div id="password-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Change Password</h3>
        <form id="password-form" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                <input type="password" id="current_password" required class="w-full px-4 py-3 border border-gray-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                <input type="password" id="new_password" required class="w-full px-4 py-3 border border-gray-300 rounded-lg">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                <input type="password" id="confirm_password" required class="w-full px-4 py-3 border border-gray-300 rounded-lg">
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="hidePasswordModal()" class="px-4 py-2 border border-gray-300 rounded-lg">Cancel</button>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium">Update Password</button>
            </div>
        </form>
    </div>
</div>

<!-- Limit Increase Modal -->
<div id="limit-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Request Limit Increase</h3>
        <form id="limit-form" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">New Limit (SAR)</label>
                <input type="number" id="new_limit" required class="w-full px-4 py-3 border border-gray-300 rounded-lg" placeholder="Enter desired limit">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Reason</label>
                <textarea id="limit_reason" rows="3" required class="w-full px-4 py-3 border border-gray-300 rounded-lg" placeholder="Why do you need a higher limit?"></textarea>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="hideLimitModal()" class="px-4 py-2 border border-gray-300 rounded-lg">Cancel</button>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium">Submit Request</button>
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

    function showPasswordModal() {
        document.getElementById('password-modal').classList.remove('hidden');
        trackEvent('password_change_start', {});
    }

    function hidePasswordModal() {
        document.getElementById('password-modal').classList.add('hidden');
    }

    function showLimitModal() {
        document.getElementById('limit-modal').classList.remove('hidden');
        trackEvent('limit_increase_start', {});
    }

    function hideLimitModal() {
        document.getElementById('limit-modal').classList.add('hidden');
    }

    document.getElementById('password-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        // Track password change with SDK
        if (typeof FraudProtection !== 'undefined') {
            await FraudProtection.trackPasswordChange({});
        }

        alert('Password changed successfully!');
        hidePasswordModal();
    });

    document.getElementById('limit-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const newLimit = document.getElementById('new_limit').value;

        // Track limit increase request with SDK
        if (typeof FraudProtection !== 'undefined') {
            await FraudProtection.trackLimitIncrease({
                new_limit: parseFloat(newLimit),
                reason: document.getElementById('limit_reason').value
            });
        }

        alert('Limit increase request submitted for review!');
        hideLimitModal();
    });
</script>
@endsection
