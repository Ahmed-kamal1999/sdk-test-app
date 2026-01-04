@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-900 to-blue-700">
    <!-- Hero Section -->
    <div class="max-w-7xl mx-auto px-4 py-20">
        <div class="text-center text-white">
            <h1 class="text-5xl font-bold mb-6">Welcome to SecureBank</h1>
            <p class="text-xl text-blue-200 mb-8">Your trusted partner for secure online banking</p>
            <div class="flex justify-center space-x-4">
                <a href="{{ route('login') }}" class="bg-white text-blue-900 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition">
                    Login
                </a>
                <a href="{{ route('register') }}" class="bg-transparent border-2 border-white text-white px-8 py-3 rounded-lg font-bold hover:bg-white hover:text-blue-900 transition">
                    Open Account
                </a>
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="max-w-7xl mx-auto px-4 py-16">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white/10 backdrop-blur rounded-xl p-6 text-white">
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Secure Banking</h3>
                <p class="text-blue-200">Advanced fraud protection powered by AI and machine learning</p>
            </div>
            <div class="bg-white/10 backdrop-blur rounded-xl p-6 text-white">
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2">Instant Transfers</h3>
                <p class="text-blue-200">Send money instantly to anyone, anywhere in the world</p>
            </div>
            <div class="bg-white/10 backdrop-blur rounded-xl p-6 text-white">
                <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-2">24/7 Protection</h3>
                <p class="text-blue-200">Real-time monitoring and alerts for suspicious activity</p>
            </div>
        </div>
    </div>
</div>
@endsection
