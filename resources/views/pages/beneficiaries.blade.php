@extends('layouts.app')

@section('title', 'Beneficiaries')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 pb-20">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Beneficiaries</h1>
        <button onclick="showAddForm()" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition">
            + Add Beneficiary
        </button>
    </div>

    <!-- Add Beneficiary Form (hidden by default) -->
    <div id="add-form" class="hidden bg-white rounded-xl shadow p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Add New Beneficiary</h2>
        <form id="beneficiary-form" class="space-y-4">
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" id="name" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Beneficiary full name">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nickname (Optional)</label>
                    <input type="text" id="nickname"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="e.g., Mom, Brother">
                </div>
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bank</label>
                    <select id="bank" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Select bank</option>
                        <option value="alrajhi">Al Rajhi Bank</option>
                        <option value="snb">Saudi National Bank</option>
                        <option value="riyad">Riyad Bank</option>
                        <option value="alinma">Alinma Bank</option>
                        <option value="sab">SAB</option>
                        <option value="albilad">Bank Albilad</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                    <select id="country" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="SA">Saudi Arabia</option>
                        <option value="AE">UAE</option>
                        <option value="KW">Kuwait</option>
                        <option value="BH">Bahrain</option>
                        <option value="QA">Qatar</option>
                        <option value="EG">Egypt</option>
                        <option value="JO">Jordan</option>
                        <option value="OTHER">Other</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">IBAN</label>
                <input type="text" id="iban" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="SA00 0000 0000 0000 0000 0000">
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="hideAddForm()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit" id="add-btn" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700">
                    Add Beneficiary
                </button>
            </div>
        </form>
    </div>

    <!-- Beneficiaries List -->
    <div class="bg-white rounded-xl shadow divide-y">
        <div class="p-4 flex items-center justify-between hover:bg-gray-50">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                    <span class="text-blue-600 font-bold">AM</span>
                </div>
                <div>
                    <p class="font-medium text-gray-900">Ahmed Mohammed</p>
                    <p class="text-sm text-gray-500">Al Rajhi Bank - SA12 **** **** 5678</p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('transfer') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Transfer</a>
                <button class="text-red-600 hover:text-red-700 text-sm font-medium">Delete</button>
            </div>
        </div>
        <div class="p-4 flex items-center justify-between hover:bg-gray-50">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                    <span class="text-green-600 font-bold">SA</span>
                </div>
                <div>
                    <p class="font-medium text-gray-900">Sara Abdullah</p>
                    <p class="text-sm text-gray-500">SNB - SA98 **** **** 4321</p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('transfer') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Transfer</a>
                <button class="text-red-600 hover:text-red-700 text-sm font-medium">Delete</button>
            </div>
        </div>
        <div class="p-4 flex items-center justify-between hover:bg-gray-50">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                    <span class="text-purple-600 font-bold">KH</span>
                </div>
                <div>
                    <p class="font-medium text-gray-900">Khalid Hassan</p>
                    <p class="text-sm text-gray-500">Riyad Bank - SA45 **** **** 9876</p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('transfer') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Transfer</a>
                <button class="text-red-600 hover:text-red-700 text-sm font-medium">Delete</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Check if user is logged in
    if (!localStorage.getItem('test_user')) {
        window.location.href = '{{ route("login") }}';
    }

    function showAddForm() {
        document.getElementById('add-form').classList.remove('hidden');
        trackEvent('add_beneficiary_start', {});
    }

    function hideAddForm() {
        document.getElementById('add-form').classList.add('hidden');
    }

    document.getElementById('beneficiary-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const name = document.getElementById('name').value;
        const bank = document.getElementById('bank').value;
        const iban = document.getElementById('iban').value;
        const country = document.getElementById('country').value;

        const btn = document.getElementById('add-btn');
        btn.disabled = true;
        btn.textContent = 'Adding...';

        // Track add beneficiary with SDK
        if (typeof FraudProtection !== 'undefined') {
            await FraudProtection.trackAddBeneficiary({
                name: name,
                bank: bank,
                iban: iban,
                country: country
            });
        }

        // Simulate API call
        setTimeout(() => {
            alert('Beneficiary added successfully!');
            location.reload();
        }, 1500);
    });
</script>
@endsection
