@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 pb-20">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-xl p-6 mb-8 text-white">
        <h1 class="text-2xl font-bold mb-2">Welcome back!</h1>
        <p class="text-blue-200">Here's your account overview</p>
    </div>

    <!-- Account Cards -->
    <div class="grid md:grid-cols-3 gap-6 mb-8">
        <!-- Main Account -->
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-sm text-gray-500">Main Account</p>
                    <p class="text-xs text-gray-400">SA12 3456 7890 1234 5678 9012</p>
                </div>
                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Active</span>
            </div>
            <p class="text-3xl font-bold text-gray-900">SAR 125,430.50</p>
            <p class="text-sm text-gray-500 mt-1">Available Balance</p>
        </div>

        <!-- Savings Account -->
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-sm text-gray-500">Savings Account</p>
                    <p class="text-xs text-gray-400">SA98 7654 3210 9876 5432 1098</p>
                </div>
                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Active</span>
            </div>
            <p class="text-3xl font-bold text-gray-900">SAR 45,200.00</p>
            <p class="text-sm text-gray-500 mt-1">Available Balance</p>
        </div>

        <!-- Credit Card -->
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl shadow p-6 text-white">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="text-sm text-gray-300">Credit Card</p>
                    <p class="text-xs text-gray-400">**** **** **** 4582</p>
                </div>
                <span class="bg-blue-500 text-white text-xs px-2 py-1 rounded">Platinum</span>
            </div>
            <p class="text-3xl font-bold">SAR 8,750.00</p>
            <p class="text-sm text-gray-400 mt-1">Outstanding Balance</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid md:grid-cols-4 gap-4 mb-8">
        <a href="{{ route('transfer') }}" class="bg-white rounded-xl shadow p-6 text-center hover:shadow-lg transition group">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-blue-200">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                </svg>
            </div>
            <p class="font-medium text-gray-900">Transfer</p>
        </a>
        <a href="{{ route('payment') }}" class="bg-white rounded-xl shadow p-6 text-center hover:shadow-lg transition group">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-green-200">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <p class="font-medium text-gray-900">Pay Bills</p>
        </a>
        <a href="{{ route('beneficiaries') }}" class="bg-white rounded-xl shadow p-6 text-center hover:shadow-lg transition group">
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-purple-200">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <p class="font-medium text-gray-900">Beneficiaries</p>
        </a>
        <a href="{{ route('settings') }}" class="bg-white rounded-xl shadow p-6 text-center hover:shadow-lg transition group">
            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:bg-gray-200">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <p class="font-medium text-gray-900">Settings</p>
        </a>
    </div>

    <!-- Recent Transactions -->
    <div class="bg-white rounded-xl shadow">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold text-gray-900">Recent Transactions</h2>
        </div>
        <div class="divide-y">
            <div class="p-4 flex items-center justify-between hover:bg-gray-50">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Transfer to Ahmed</p>
                        <p class="text-sm text-gray-500">Today, 2:30 PM</p>
                    </div>
                </div>
                <p class="font-bold text-red-600">- SAR 5,000.00</p>
            </div>
            <div class="p-4 flex items-center justify-between hover:bg-gray-50">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Salary Deposit</p>
                        <p class="text-sm text-gray-500">Jan 1, 2026</p>
                    </div>
                </div>
                <p class="font-bold text-green-600">+ SAR 25,000.00</p>
            </div>
            <div class="p-4 flex items-center justify-between hover:bg-gray-50">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">STC Bill Payment</p>
                        <p class="text-sm text-gray-500">Dec 28, 2025</p>
                    </div>
                </div>
                <p class="font-bold text-red-600">- SAR 350.00</p>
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
</script>
@endsection
