@extends('layouts.app')

@section('title', 'Transfer Money')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8 pb-20">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Transfer Money</h1>

    <!-- Transfer Type Tabs -->
    <div class="flex space-x-2 mb-6">
        <button onclick="selectTransferType('local')" id="tab-local" class="flex-1 py-3 px-4 rounded-lg font-medium transition bg-blue-600 text-white">
            Local Transfer
        </button>
        <button onclick="selectTransferType('international')" id="tab-international" class="flex-1 py-3 px-4 rounded-lg font-medium transition bg-white text-gray-700 hover:bg-gray-50">
            International
        </button>
        <button onclick="selectTransferType('own')" id="tab-own" class="flex-1 py-3 px-4 rounded-lg font-medium transition bg-white text-gray-700 hover:bg-gray-50">
            Between Accounts
        </button>
    </div>

    <!-- Transfer Form -->
    <div class="bg-white rounded-xl shadow p-6">
        <form id="transfer-form" class="space-y-6">
            <!-- From Account -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Account</label>
                <select id="from_account" name="from_account" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="main">Main Account - SAR 125,430.50</option>
                    <option value="savings">Savings Account - SAR 45,200.00</option>
                </select>
            </div>

            <!-- Beneficiary Selection (for local/international) -->
            <div id="beneficiary-section">
                <label class="block text-sm font-medium text-gray-700 mb-1">Beneficiary</label>
                <select id="beneficiary" name="beneficiary"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select beneficiary</option>
                    <option value="ahmed">Ahmed Mohammed - Al Rajhi Bank</option>
                    <option value="sara">Sara Abdullah - SNB</option>
                    <option value="khalid">Khalid Hassan - Riyad Bank</option>
                    <option value="new">+ Add New Beneficiary</option>
                </select>
            </div>

            <!-- New Beneficiary Form (hidden by default) -->
            <div id="new-beneficiary-form" class="hidden space-y-4 p-4 bg-gray-50 rounded-lg">
                <h3 class="font-medium text-gray-900">New Beneficiary Details</h3>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" id="new_name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Beneficiary full name">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bank</label>
                    <select id="new_bank" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Select bank</option>
                        <option value="alrajhi">Al Rajhi Bank</option>
                        <option value="snb">Saudi National Bank</option>
                        <option value="riyad">Riyad Bank</option>
                        <option value="alinma">Alinma Bank</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">IBAN</label>
                    <input type="text" id="new_iban" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="SA00 0000 0000 0000 0000 0000">
                </div>
            </div>

            <!-- To Account (for own transfers) -->
            <div id="to-account-section" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">To Account</label>
                <select id="to_account" name="to_account"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="savings">Savings Account - SAR 45,200.00</option>
                    <option value="main">Main Account - SAR 125,430.50</option>
                </select>
            </div>

            <!-- Amount -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Amount (SAR)</label>
                <input type="number" id="amount" name="amount" required min="1" step="0.01"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="0.00">
                <p class="text-xs text-gray-500 mt-1">Daily limit: SAR 100,000</p>
            </div>

            <!-- Purpose (for international) -->
            <div id="purpose-section" class="hidden">
                <label class="block text-sm font-medium text-gray-700 mb-1">Purpose of Transfer</label>
                <select id="purpose" name="purpose"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select purpose</option>
                    <option value="family">Family Support</option>
                    <option value="education">Education</option>
                    <option value="medical">Medical</option>
                    <option value="investment">Investment</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <!-- Notes -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes (Optional)</label>
                <textarea id="notes" name="notes" rows="2"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Add a note for this transfer"></textarea>
            </div>

            <!-- Summary -->
            <div class="bg-gray-50 rounded-lg p-4">
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-500">Transfer Amount</span>
                    <span id="display-amount" class="font-medium">SAR 0.00</span>
                </div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-500">Transfer Fee</span>
                    <span id="display-fee" class="font-medium">SAR 0.00</span>
                </div>
                <div class="flex justify-between text-lg font-bold border-t pt-2">
                    <span>Total</span>
                    <span id="display-total">SAR 0.00</span>
                </div>
            </div>

            <button type="submit" id="transfer-btn"
                    class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition">
                Transfer Now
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

    let transferType = 'local';
    let isNewBeneficiary = false;

    function selectTransferType(type) {
        transferType = type;

        // Update tabs
        document.querySelectorAll('[id^="tab-"]').forEach(tab => {
            tab.classList.remove('bg-blue-600', 'text-white');
            tab.classList.add('bg-white', 'text-gray-700');
        });
        document.getElementById('tab-' + type).classList.remove('bg-white', 'text-gray-700');
        document.getElementById('tab-' + type).classList.add('bg-blue-600', 'text-white');

        // Show/hide sections
        document.getElementById('beneficiary-section').classList.toggle('hidden', type === 'own');
        document.getElementById('to-account-section').classList.toggle('hidden', type !== 'own');
        document.getElementById('purpose-section').classList.toggle('hidden', type !== 'international');
        document.getElementById('new-beneficiary-form').classList.add('hidden');

        // Update fee
        updateTotal();

        trackEvent('transfer_type_select', { type: type });
    }

    // Handle beneficiary selection
    document.getElementById('beneficiary').addEventListener('change', function() {
        isNewBeneficiary = this.value === 'new';
        document.getElementById('new-beneficiary-form').classList.toggle('hidden', !isNewBeneficiary);

        if (isNewBeneficiary) {
            trackEvent('add_beneficiary_start', {});
        }
    });

    // Update amount display
    document.getElementById('amount').addEventListener('input', updateTotal);

    function updateTotal() {
        const amount = parseFloat(document.getElementById('amount').value) || 0;
        let fee = 0;

        if (transferType === 'international') {
            fee = Math.max(25, amount * 0.001); // 0.1% or minimum 25 SAR
        }

        document.getElementById('display-amount').textContent = 'SAR ' + amount.toFixed(2);
        document.getElementById('display-fee').textContent = 'SAR ' + fee.toFixed(2);
        document.getElementById('display-total').textContent = 'SAR ' + (amount + fee).toFixed(2);
    }

    // Form submission
    document.getElementById('transfer-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const amount = parseFloat(document.getElementById('amount').value);
        const beneficiary = document.getElementById('beneficiary').value;

        const btn = document.getElementById('transfer-btn');
        btn.disabled = true;
        btn.textContent = 'Processing...';

        // Track new beneficiary if applicable
        if (isNewBeneficiary && typeof FraudProtection !== 'undefined') {
            await FraudProtection.trackAddBeneficiary({
                name: document.getElementById('new_name').value,
                bank: document.getElementById('new_bank').value,
                iban: document.getElementById('new_iban').value
            });
        }

        // Track transfer with SDK
        if (typeof FraudProtection !== 'undefined') {
            await FraudProtection.trackTransfer({
                amount: amount,
                currency: 'SAR',
                is_new_beneficiary: isNewBeneficiary,
                is_international: transferType === 'international',
                beneficiary_id: beneficiary,
                transfer_type: transferType
            });
        }

        // Simulate processing
        setTimeout(() => {
            alert('Transfer successful! SAR ' + amount.toFixed(2) + ' transferred.');
            window.location.href = '{{ route("dashboard") }}';
        }, 2000);
    });

    // Track form interactions
    document.getElementById('amount').addEventListener('focus', () => trackEvent('form_focus', { field: 'amount', form: 'transfer' }));
    document.getElementById('beneficiary').addEventListener('focus', () => trackEvent('form_focus', { field: 'beneficiary', form: 'transfer' }));
</script>
@endsection
