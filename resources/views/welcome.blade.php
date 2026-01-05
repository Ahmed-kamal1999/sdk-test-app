<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fraud Protection SDK Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen">
    <!-- Load SDK from Fraud Protection System -->
    <script src="http://157.173.203.86/sdk/fp.js" onerror="console.error('Failed to load SDK'); document.getElementById('sdk-status').textContent='SDK Load Failed'; document.getElementById('sdk-status').classList.add('text-red-400');"></script>

    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8 text-center">Fraud Protection SDK Test</h1>

        <!-- Status Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-gray-800 rounded-lg p-4">
                <h3 class="text-sm text-gray-400">SDK Status</h3>
                <p id="sdk-status" class="text-2xl font-bold text-yellow-400">Loading...</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-4">
                <h3 class="text-sm text-gray-400">Device ID</h3>
                <p id="device-id" class="text-sm font-mono text-green-400 truncate">-</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-4">
                <h3 class="text-sm text-gray-400">Session ID</h3>
                <p id="session-id" class="text-sm font-mono text-blue-400 truncate">-</p>
            </div>
            <div class="bg-gray-800 rounded-lg p-4">
                <h3 class="text-sm text-gray-400">Risk Score</h3>
                <p id="risk-score" class="text-2xl font-bold text-green-400">-</p>
            </div>
        </div>

        <!-- Behavioral Metrics -->
        <div class="bg-gray-800 rounded-lg p-6 mb-8">
            <h2 class="text-xl font-bold mb-4">Live Behavioral Metrics</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <span class="text-gray-400 text-sm">Mouse Movements</span>
                    <p id="mouse-moves" class="text-xl font-mono">0</p>
                </div>
                <div>
                    <span class="text-gray-400 text-sm">Clicks</span>
                    <p id="clicks" class="text-xl font-mono">0</p>
                </div>
                <div>
                    <span class="text-gray-400 text-sm">Keystrokes</span>
                    <p id="keystrokes" class="text-xl font-mono">0</p>
                </div>
                <div>
                    <span class="text-gray-400 text-sm">Scroll Events</span>
                    <p id="scrolls" class="text-xl font-mono">0</p>
                </div>
            </div>
        </div>

        <!-- Bot Detection Status -->
        <div class="bg-gray-800 rounded-lg p-6 mb-8">
            <h2 class="text-xl font-bold mb-4">Bot Detection Signals</h2>
            <div id="bot-signals" class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="flex items-center gap-2">
                    <span id="bot-selenium" class="w-3 h-3 rounded-full bg-gray-500"></span>
                    <span class="text-sm">Selenium</span>
                </div>
                <div class="flex items-center gap-2">
                    <span id="bot-puppeteer" class="w-3 h-3 rounded-full bg-gray-500"></span>
                    <span class="text-sm">Puppeteer</span>
                </div>
                <div class="flex items-center gap-2">
                    <span id="bot-playwright" class="w-3 h-3 rounded-full bg-gray-500"></span>
                    <span class="text-sm">Playwright</span>
                </div>
                <div class="flex items-center gap-2">
                    <span id="bot-headless" class="w-3 h-3 rounded-full bg-gray-500"></span>
                    <span class="text-sm">Headless</span>
                </div>
                <div class="flex items-center gap-2">
                    <span id="bot-webdriver" class="w-3 h-3 rounded-full bg-gray-500"></span>
                    <span class="text-sm">WebDriver</span>
                </div>
                <div class="flex items-center gap-2">
                    <span id="bot-phantomjs" class="w-3 h-3 rounded-full bg-gray-500"></span>
                    <span class="text-sm">PhantomJS</span>
                </div>
                <div class="flex items-center gap-2">
                    <span id="bot-cdp" class="w-3 h-3 rounded-full bg-gray-500"></span>
                    <span class="text-sm">CDP</span>
                </div>
                <div class="flex items-center gap-2">
                    <span id="bot-incognito" class="w-3 h-3 rounded-full bg-gray-500"></span>
                    <span class="text-sm">Incognito</span>
                </div>
            </div>
        </div>

        <!-- Test Actions -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <!-- Login Test -->
            <div class="bg-gray-800 rounded-lg p-6">
                <h2 class="text-xl font-bold mb-4">Test Login</h2>
                <form id="login-form" class="space-y-4">
                    <div>
                        <label class="block text-sm text-gray-400 mb-1">Email</label>
                        <input type="email" id="login-email" class="w-full bg-gray-700 rounded px-3 py-2 text-white" placeholder="test@example.com">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-400 mb-1">Password</label>
                        <input type="password" id="login-password" class="w-full bg-gray-700 rounded px-3 py-2 text-white" placeholder="password">
                    </div>
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 rounded py-2 font-bold">
                        Simulate Login
                    </button>
                </form>
            </div>

            <!-- Payment Test -->
            <div class="bg-gray-800 rounded-lg p-6">
                <h2 class="text-xl font-bold mb-4">Test Payment</h2>
                <form id="payment-form" class="space-y-4">
                    <div>
                        <label class="block text-sm text-gray-400 mb-1">Card Number</label>
                        <input type="text" id="card-number" class="w-full bg-gray-700 rounded px-3 py-2 text-white" placeholder="4111 1111 1111 1111">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-400 mb-1">Expiry</label>
                            <input type="text" id="card-expiry" class="w-full bg-gray-700 rounded px-3 py-2 text-white" placeholder="12/25">
                        </div>
                        <div>
                            <label class="block text-sm text-gray-400 mb-1">CVV</label>
                            <input type="text" id="card-cvv" class="w-full bg-gray-700 rounded px-3 py-2 text-white" placeholder="123">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-400 mb-1">Amount</label>
                        <input type="text" id="payment-amount" class="w-full bg-gray-700 rounded px-3 py-2 text-white" placeholder="99.99">
                    </div>
                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 rounded py-2 font-bold">
                        Simulate Payment
                    </button>
                </form>
            </div>
        </div>

        <!-- Custom Event Tracking -->
        <div class="bg-gray-800 rounded-lg p-6 mb-8">
            <h2 class="text-xl font-bold mb-4">Track Custom Event</h2>
            <div class="flex gap-4">
                <select id="event-type" class="bg-gray-700 rounded px-3 py-2 text-white flex-1">
                    <option value="button_click">Button Click</option>
                    <option value="form_submit">Form Submit</option>
                    <option value="page_view">Page View</option>
                    <option value="add_to_cart">Add to Cart</option>
                    <option value="checkout_start">Checkout Start</option>
                    <option value="signup">Signup</option>
                </select>
                <button onclick="trackCustomEvent()" class="bg-purple-600 hover:bg-purple-700 rounded px-6 py-2 font-bold">
                    Track Event
                </button>
            </div>
        </div>

        <!-- Events Log -->
        <div class="bg-gray-800 rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4">Events Log</h2>
            <div id="events-log" class="bg-gray-900 rounded p-4 h-64 overflow-y-auto font-mono text-sm">
                <p class="text-gray-500">Waiting for events...</p>
            </div>
        </div>

        <!-- Network & Location Info -->
        <div class="bg-gray-800 rounded-lg p-6 mt-8">
            <h2 class="text-xl font-bold mb-4">Network & Location Info</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Network Info -->
                <div>
                    <h3 class="text-lg font-semibold text-blue-400 mb-3">Network</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-400">IP Address:</span>
                            <span id="network-ip" class="font-mono text-green-400">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">ISP:</span>
                            <span id="network-isp" class="font-mono text-green-400">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Organization:</span>
                            <span id="network-org" class="font-mono text-green-400">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">ASN:</span>
                            <span id="network-asn" class="font-mono text-green-400">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Mobile Network:</span>
                            <span id="network-mobile" class="font-mono text-green-400">-</span>
                        </div>
                    </div>
                </div>
                <!-- Location Info -->
                <div>
                    <h3 class="text-lg font-semibold text-purple-400 mb-3">Location</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Country:</span>
                            <span id="location-country" class="font-mono text-green-400">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Region:</span>
                            <span id="location-region" class="font-mono text-green-400">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">City:</span>
                            <span id="location-city" class="font-mono text-green-400">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Timezone:</span>
                            <span id="location-timezone" class="font-mono text-green-400">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-400">Coordinates:</span>
                            <span id="location-coords" class="font-mono text-green-400">-</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Device Fingerprint Details -->
        <div class="bg-gray-800 rounded-lg p-6 mt-8">
            <h2 class="text-xl font-bold mb-4">Device Fingerprint Details</h2>
            <pre id="fingerprint-details" class="bg-gray-900 rounded p-4 overflow-x-auto text-sm text-green-400">Loading...</pre>
        </div>
    </div>

    <script>
        // Counters for behavioral metrics
        let mouseMoves = 0;
        let clicks = 0;
        let keystrokes = 0;
        let scrolls = 0;
        let eventsLog = [];

        function logEvent(type, data) {
            const timestamp = new Date().toLocaleTimeString();
            eventsLog.unshift({ timestamp, type, data });
            if (eventsLog.length > 50) eventsLog.pop();

            const logEl = document.getElementById('events-log');
            logEl.innerHTML = eventsLog.map(e =>
                `<div class="mb-1"><span class="text-gray-500">[${e.timestamp}]</span> <span class="text-yellow-400">${e.type}</span>: ${JSON.stringify(e.data)}</div>`
            ).join('');
        }

        function updateBotSignal(id, detected) {
            const el = document.getElementById(id);
            if (detected) {
                el.classList.remove('bg-gray-500', 'bg-green-500');
                el.classList.add('bg-red-500');
            } else {
                el.classList.remove('bg-gray-500', 'bg-red-500');
                el.classList.add('bg-green-500');
            }
        }

        // Track mouse movements
        document.addEventListener('mousemove', () => {
            mouseMoves++;
            document.getElementById('mouse-moves').textContent = mouseMoves;
        });

        // Track clicks
        document.addEventListener('click', () => {
            clicks++;
            document.getElementById('clicks').textContent = clicks;
        });

        // Track keystrokes
        document.addEventListener('keydown', () => {
            keystrokes++;
            document.getElementById('keystrokes').textContent = keystrokes;
        });

        // Track scrolls
        document.addEventListener('scroll', () => {
            scrolls++;
            document.getElementById('scrolls').textContent = scrolls;
        });

        // Initialize SDK immediately when page loads
        async function initializeSDK() {
            console.log('Initializing Fraud Protection SDK...');
            logEvent('INIT_START', { timestamp: Date.now() });

            if (typeof FraudProtection === 'undefined') {
                console.error('FraudProtection SDK not loaded');
                document.getElementById('sdk-status').textContent = 'SDK Not Loaded';
                document.getElementById('sdk-status').classList.remove('text-yellow-400');
                document.getElementById('sdk-status').classList.add('text-red-400');
                logEvent('ERROR', { message: 'FraudProtection SDK not loaded' });
                return;
            }

            try {
                await FraudProtection.init({
                    apiKey: 'pk_TRtYs9H8eoaoUvweeXDi82zJZVWBDFta',
                    projectId: '1',
                    endpoint: 'http://157.173.203.86/api/v1',
                    debug: true,
                    onReady: function(fp) {
                        console.log('SDK Ready:', fp);
                        document.getElementById('sdk-status').textContent = 'Connected';
                        document.getElementById('sdk-status').classList.remove('text-yellow-400');
                        document.getElementById('sdk-status').classList.add('text-green-400');

                        document.getElementById('device-id').textContent = fp.deviceId || 'N/A';
                        document.getElementById('session-id').textContent = fp.sessionId || 'N/A';

                        logEvent('SDK_READY', { deviceId: fp.deviceId, sessionId: fp.sessionId });

                        // Display Network Info
                        if (fp.network) {
                            document.getElementById('network-ip').textContent = fp.network.ip || '-';
                            document.getElementById('network-isp').textContent = fp.network.isp || '-';
                            document.getElementById('network-org').textContent = fp.network.organization || '-';
                            document.getElementById('network-asn').textContent = fp.network.asn || '-';
                            document.getElementById('network-mobile').textContent = fp.network.is_mobile ? 'Yes' : 'No';
                            logEvent('NETWORK_INFO', fp.network);
                        }

                        // Display Location Info
                        if (fp.location) {
                            document.getElementById('location-country').textContent = (fp.location.country || '-') + ' (' + (fp.location.country_code || '') + ')';
                            document.getElementById('location-region').textContent = fp.location.region || '-';
                            document.getElementById('location-city').textContent = fp.location.city || '-';
                            document.getElementById('location-timezone').textContent = fp.location.timezone || '-';
                            if (fp.location.latitude && fp.location.longitude) {
                                document.getElementById('location-coords').textContent = fp.location.latitude + ', ' + fp.location.longitude;
                            }
                            logEvent('LOCATION_INFO', fp.location);
                        }

                        // Get and display fingerprint details
                        const fingerprint = FraudProtection.getFingerprint();
                        if (fingerprint) {
                            document.getElementById('fingerprint-details').textContent = JSON.stringify(fingerprint, null, 2);
                        }

                        // Update bot signals
                        if (fingerprint && fingerprint.bot) {
                            updateBotSignal('bot-selenium', fingerprint.selenium);
                            updateBotSignal('bot-puppeteer', fingerprint.puppeteer);
                            updateBotSignal('bot-headless', fingerprint.isHeadless);
                            updateBotSignal('bot-webdriver', fingerprint.webDriverDetected);
                            updateBotSignal('bot-incognito', fingerprint.incognitoMode);
                        }
                    },
                    onRisk: function(risk) {
                        console.log('Risk Update:', risk);
                        document.getElementById('risk-score').textContent = risk.score || '0';
                        const scoreEl = document.getElementById('risk-score');

                        if (risk.score >= 70) {
                            scoreEl.className = 'text-2xl font-bold text-red-400';
                        } else if (risk.score >= 40) {
                            scoreEl.className = 'text-2xl font-bold text-yellow-400';
                        } else {
                            scoreEl.className = 'text-2xl font-bold text-green-400';
                        }

                        logEvent('RISK_UPDATE', risk);
                    },
                    onError: function(error) {
                        console.error('SDK Error:', error);
                        document.getElementById('sdk-status').textContent = 'Error';
                        document.getElementById('sdk-status').classList.remove('text-yellow-400');
                        document.getElementById('sdk-status').classList.add('text-red-400');
                        logEvent('SDK_ERROR', { error: error.message || error });
                    }
                });

                console.log('SDK Init completed, Session ID:', FraudProtection.getSessionId());

            } catch (err) {
                console.error('SDK Init failed:', err);
                document.getElementById('sdk-status').textContent = 'Init Failed';
                document.getElementById('sdk-status').classList.remove('text-yellow-400');
                document.getElementById('sdk-status').classList.add('text-red-400');
                logEvent('INIT_FAILED', { error: err.message });
            }
        }

        // Call init immediately
        initializeSDK();

        // Login form handler
        document.getElementById('login-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('login-email').value;

            if (typeof FraudProtection !== 'undefined') {
                FraudProtection.trackEvent('login_attempt', {
                    email: email,
                    timestamp: Date.now()
                });

                // Set user ID
                FraudProtection.setUserId(email);
            }

            logEvent('LOGIN_ATTEMPT', { email });
            alert('Login event tracked! Check the Fraud Protection dashboard.');
        });

        // Payment form handler
        document.getElementById('payment-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const amount = document.getElementById('payment-amount').value;

            if (typeof FraudProtection !== 'undefined') {
                FraudProtection.trackEvent('payment_attempt', {
                    amount: parseFloat(amount) || 0,
                    currency: 'USD',
                    timestamp: Date.now()
                });
            }

            logEvent('PAYMENT_ATTEMPT', { amount });
            alert('Payment event tracked! Check the Fraud Protection dashboard.');
        });

        // Custom event tracking
        function trackCustomEvent() {
            const eventType = document.getElementById('event-type').value;

            if (typeof FraudProtection !== 'undefined') {
                FraudProtection.trackEvent(eventType, {
                    source: 'manual_test',
                    timestamp: Date.now()
                });
            }

            logEvent('CUSTOM_EVENT', { type: eventType });
        }

        // Periodically update risk score
        setInterval(function() {
            if (typeof FraudProtection !== 'undefined' && FraudProtection.getRiskScore) {
                const risk = FraudProtection.getRiskScore();
                if (risk && risk.score !== undefined) {
                    document.getElementById('risk-score').textContent = risk.score;
                }
            }
        }, 5000);
    </script>
</body>
</html>
