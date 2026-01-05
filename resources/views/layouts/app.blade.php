<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SecureBank') - SecureBank</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af',
                        secondary: '#3b82f6',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Fraud Protection SDK -->
    <script src="http://157.173.203.86/sdk/fp.js"></script>

    <!-- Navigation -->
    @if(request()->routeIs('dashboard') || request()->routeIs('payment') || request()->routeIs('transfer') || request()->routeIs('beneficiaries') || request()->routeIs('settings') || request()->routeIs('profile'))
    <nav class="bg-primary text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center space-x-8">
                    <a href="{{ route('dashboard') }}" class="text-xl font-bold">SecureBank</a>
                    <div class="hidden md:flex space-x-4">
                        <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded hover:bg-blue-700 {{ request()->routeIs('dashboard') ? 'bg-blue-700' : '' }}">Dashboard</a>
                        <a href="{{ route('transfer') }}" class="px-3 py-2 rounded hover:bg-blue-700 {{ request()->routeIs('transfer') ? 'bg-blue-700' : '' }}">Transfer</a>
                        <a href="{{ route('payment') }}" class="px-3 py-2 rounded hover:bg-blue-700 {{ request()->routeIs('payment') ? 'bg-blue-700' : '' }}">Payment</a>
                        <a href="{{ route('beneficiaries') }}" class="px-3 py-2 rounded hover:bg-blue-700 {{ request()->routeIs('beneficiaries') ? 'bg-blue-700' : '' }}">Beneficiaries</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('settings') }}" class="hover:text-gray-200">Settings</a>
                    <a href="{{ route('profile') }}" class="hover:text-gray-200">Profile</a>
                    <a href="{{ route('home') }}" class="bg-red-600 px-4 py-2 rounded hover:bg-red-700">Logout</a>
                </div>
            </div>
        </div>
    </nav>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- SDK Status Bar -->
    <div id="sdk-status-bar" class="fixed bottom-0 left-0 right-0 bg-gray-900 text-white text-xs py-2 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <span>SDK: <span id="sdk-status" class="text-yellow-400">Loading...</span></span>
                    <span>Session: <span id="session-id" class="text-blue-400 font-mono">—</span></span>
                    <span>Device: <span id="device-id" class="text-purple-400 font-mono">—</span></span>
                </div>
                <div class="flex items-center space-x-4">
                    <span>Risk: <span id="risk-score" class="font-bold text-green-400">0</span></span>
                    <span>Events: <span id="event-count" class="text-gray-400">0</span></span>
                </div>
            </div>
            <!-- Network & Location Row -->
            <div class="flex justify-between items-center mt-1 pt-1 border-t border-gray-700">
                <div class="flex items-center space-x-4">
                    <span>IP: <span id="network-ip" class="text-cyan-400 font-mono">—</span></span>
                    <span>ISP: <span id="network-isp" class="text-cyan-400">—</span></span>
                    <span>ASN: <span id="network-asn" class="text-cyan-400 font-mono">—</span></span>
                </div>
                <div class="flex items-center space-x-4">
                    <span>Country: <span id="location-country" class="text-orange-400">—</span></span>
                    <span>City: <span id="location-city" class="text-orange-400">—</span></span>
                    <span>TZ: <span id="location-tz" class="text-orange-400">—</span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- SDK Initialization -->
    <script>
        let eventCount = 0;
        let currentUser = localStorage.getItem('test_user') || null;

        // Initialize SDK on every page load
        async function initSDK() {
            if (typeof FraudProtection === 'undefined') {
                document.getElementById('sdk-status').textContent = 'Not Loaded';
                document.getElementById('sdk-status').className = 'text-red-400';
                return;
            }

            try {
                await FraudProtection.init({
                    apiKey: 'pk_TRtYs9H8eoaoUvweeXDi82zJZVWBDFta',
                    projectId: '1',
                    endpoint: 'http://157.173.203.86/api/v1',
                    debug: true,
                    onReady: function(fp) {
                        document.getElementById('sdk-status').textContent = 'Connected';
                        document.getElementById('sdk-status').className = 'text-green-400';
                        document.getElementById('session-id').textContent = fp.sessionId ? fp.sessionId.substring(0, 8) + '...' : '—';
                        document.getElementById('device-id').textContent = fp.deviceId ? fp.deviceId.substring(0, 8) + '...' : '—';

                        // Display Network Info
                        if (fp.network) {
                            document.getElementById('network-ip').textContent = fp.network.ip || '—';
                            document.getElementById('network-isp').textContent = fp.network.isp || '—';
                            document.getElementById('network-asn').textContent = fp.network.asn ? fp.network.asn.substring(0, 20) + '...' : '—';
                        }

                        // Display Location Info
                        if (fp.location) {
                            document.getElementById('location-country').textContent = fp.location.country ? fp.location.country + ' (' + (fp.location.country_code || '') + ')' : '—';
                            document.getElementById('location-city').textContent = fp.location.city || '—';
                            document.getElementById('location-tz').textContent = fp.location.timezone || '—';
                        }

                        // Set user if logged in
                        if (currentUser) {
                            FraudProtection.setUserId(currentUser);
                        }

                        // Track page view
                        FraudProtection.trackEvent('page_view', {
                            page: window.location.pathname,
                            title: document.title
                        });
                        eventCount++;
                        document.getElementById('event-count').textContent = eventCount;
                    },
                    onRisk: function(risk) {
                        const scoreEl = document.getElementById('risk-score');
                        scoreEl.textContent = risk.score || 0;
                        if (risk.score >= 70) {
                            scoreEl.className = 'font-bold text-red-400';
                        } else if (risk.score >= 40) {
                            scoreEl.className = 'font-bold text-yellow-400';
                        } else {
                            scoreEl.className = 'font-bold text-green-400';
                        }
                    },
                    onError: function(error) {
                        document.getElementById('sdk-status').textContent = 'Error';
                        document.getElementById('sdk-status').className = 'text-red-400';
                    }
                });
            } catch (err) {
                console.error('SDK init error:', err);
            }
        }

        // Helper to track events and update counter
        function trackEvent(type, data) {
            if (typeof FraudProtection !== 'undefined') {
                FraudProtection.trackEvent(type, data);
                eventCount++;
                document.getElementById('event-count').textContent = eventCount;
            }
        }

        // Initialize on load
        initSDK();
    </script>

    @yield('scripts')
</body>
</html>
