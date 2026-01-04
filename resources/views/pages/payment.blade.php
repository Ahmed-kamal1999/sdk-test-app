@extends('layouts.app')

@section('title', 'Pay Bills')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8 pb-20">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Pay Bills</h1>

    <!-- Bill Categories -->
    <div class="grid grid-cols-4 gap-4 mb-8">
        <button onclick="selectCategory('electricity')" class="category-btn bg-white rounded-xl shadow p-4 text-center hover:shadow-lg transition" data-category="electricity">
            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-2">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <p class="text-sm font-medium text-gray-700">Electricity</p>
        </button>
        <button onclick="selectCategory('water')" class="category-btn bg-white rounded-xl shadow p-4 text-center hover:shadow-lg transition" data-category="water">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                </svg>
            </div>
            <p class="text-sm font-medium text-gray-700">Water</p>
        </button>
        <button onclick="selectCategory('telecom')" class="category-btn bg-white rounded-xl shadow p-4 text-center hover:shadow-lg transition" data-category="telecom">
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-2">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
            </div>
            <p class="text-sm font-medium text-gray-700">Telecom</p>
        </button>
        <button onclick="selectCategory('internet')" class="category-btn bg-white rounded-xl shadow p-4 text-center hover:shadow-lg transition" data-category="internet">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                </svg>
            </div>
            <p class="text-sm font-medium text-gray-700">Internet</p>
        </button>
    </div>

    <!-- Payment Form -->
    <div class="bg-white rounded-xl shadow p-6">
        <form id="payment-form" class="space-y-6">
            <div id="category-label" class="text-lg font-medium text-gray-900 mb-4">Select a category above</div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Service Provider</label>
                <select id="provider" name="provider" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select provider</option>
                    <option value="sec">Saudi Electricity Company</option>
                    <option value="nwc">National Water Company</option>
                    <option value="stc">STC</option>
                    <option value="mobily">Mobily</option>
                    <option value="zain">Zain</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number / Bill Number</label>
                <input type="text" id="account_number" name="account_number" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Enter your account or bill number">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Amount (SAR)</label>
                <input type="number" id="amount" name="amount" required min="1" step="0.01"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="0.00">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pay From</label>
                <select id="from_account" name="from_account" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="main">Main Account (SAR 125,430.50)</option>
                    <option value="savings">Savings Account (SAR 45,200.00)</option>
                </select>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-500">Payment Amount</span>
                    <span id="display-amount" class="font-medium">SAR 0.00</span>
                </div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-500">Service Fee</span>
                    <span class="font-medium">SAR 0.00</span>
                </div>
                <div class="flex justify-between text-lg font-bold border-t pt-2">
                    <span>Total</span>
                    <span id="display-total">SAR 0.00</span>
                </div>
            </div>

            <button type="submit" id="pay-btn"
                    class="w-full bg-green-600 text-white py-3 rounded-lg font-bold hover:bg-green-700 transition">
                Pay Now
            </button>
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

    let selectedCategory = null;

    function selectCategory(category) {
        selectedCategory = category;
        document.querySelectorAll('.category-btn').forEach(btn => {
            btn.classList.remove('ring-2', 'ring-blue-500');
        });
        document.querySelector(`[data-category="${category}"]`).classList.add('ring-2', 'ring-blue-500');

        const labels = {
            'electricity': 'Pay Electricity Bill',
            'water': 'Pay Water Bill',
            'telecom': 'Pay Telecom Bill',
            'internet': 'Pay Internet Bill'
        };
        document.getElementById('category-label').textContent = labels[category];

        trackEvent('category_select', { category: category, page: 'payment' });
    }

    // Update amount display
    document.getElementById('amount').addEventListener('input', function() {
        const amount = parseFloat(this.value) || 0;
        document.getElementById('display-amount').textContent = 'SAR ' + amount.toFixed(2);
        document.getElementById('display-total').textContent = 'SAR ' + amount.toFixed(2);
    });

    // Form submission
    document.getElementById('payment-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const amount = parseFloat(document.getElementById('amount').value);
        const provider = document.getElementById('provider').value;
        const accountNumber = document.getElementById('account_number').value;

        const btn = document.getElementById('pay-btn');
        btn.disabled = true;
        btn.textContent = 'Processing...';

        // Track payment with SDK
        if (typeof FraudProtection !== 'undefined') {
            await FraudProtection.trackPayment({
                amount: amount,
                currency: 'SAR',
                category: selectedCategory,
                provider: provider,
                account_number: accountNumber,
                payment_method: 'bank_account'
            });
        }

        // Simulate processing
        setTimeout(() => {
            alert('Payment successful! SAR ' + amount.toFixed(2) + ' paid to ' + provider);
            window.location.href = '{{ route("dashboard") }}';
        }, 2000);
    });

    // Track form interactions
    document.getElementById('provider').addEventListener('change', () => trackEvent('form_change', { field: 'provider' }));
    document.getElementById('account_number').addEventListener('focus', () => trackEvent('form_focus', { field: 'account_number' }));
    document.getElementById('amount').addEventListener('focus', () => trackEvent('form_focus', { field: 'amount' }));
</script>
@endsection
