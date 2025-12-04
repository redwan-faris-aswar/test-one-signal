<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>OneSignal Testing Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg p-6 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">OneSignal Testing Dashboard</h1>
                        <p class="text-blue-100">Test and manage push notifications</p>
                    </div>
                    <a href="/tag-manager" class="bg-white text-blue-600 px-6 py-2 rounded-lg hover:bg-blue-50 transition duration-200 font-semibold">
                        🏷️ Tag Manager
                    </a>
                </div>
            </div>

            <!-- OneSignal Status -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4 text-gray-800">OneSignal Status</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600">Subscription Status</p>
                        <p id="subscription-status" class="text-lg font-semibold text-blue-600">Checking...</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600">Player ID</p>
                        <p id="player-id" class="text-sm font-mono text-green-600 break-all">Not available</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600">Permission</p>
                        <p id="permission-status" class="text-lg font-semibold text-purple-600">Checking...</p>
                    </div>
                </div>
                <div class="mt-4">
                    <button id="subscribe-btn" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                        Subscribe to Notifications
                    </button>
                    <button id="unsubscribe-btn" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition duration-200 ml-2">
                        Unsubscribe
                    </button>
                </div>
            </div>

            <!-- Configuration Instructions -->
            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6">
                <h3 class="font-semibold text-yellow-800 mb-2">⚙️ Configuration Required</h3>
                <p class="text-yellow-700 mb-2">Before testing, please configure your OneSignal settings:</p>
                <ol class="list-decimal list-inside text-yellow-700 space-y-1 ml-4">
                    <li>Update <code class="bg-yellow-100 px-2 py-1 rounded">.env</code> file with your OneSignal credentials</li>
                    <li>Replace <code class="bg-yellow-100 px-2 py-1 rounded">YOUR_APP_ID_HERE</code> in the JavaScript below with your actual App ID</li>
                    <li>Make sure your site is served over HTTPS (or localhost for testing)</li>
                </ol>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Send to All Users -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800">📢 Send to All Users</h2>
                    <form id="send-to-all-form">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Title</label>
                            <input type="text" name="title" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   placeholder="Notification Title">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Message</label>
                            <textarea name="message" required rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                      placeholder="Notification message"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">URL (Optional)</label>
                            <input type="url" name="url"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   placeholder="https://example.com">
                        </div>
                        <button type="submit"
                                class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold">
                            Send to All
                        </button>
                    </form>
                    <div id="send-all-result" class="mt-4"></div>
                </div>

                <!-- Send to Specific User -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800">👤 Send to Specific User</h2>
                    <form id="send-to-user-form">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Player ID</label>
                            <input type="text" name="player_id" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                                   placeholder="Player ID">
                            <button type="button" id="use-my-id" class="text-sm text-purple-600 hover:text-purple-800 mt-1">
                                Use My Player ID
                            </button>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Title</label>
                            <input type="text" name="title" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                                   placeholder="Notification Title">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Message</label>
                            <textarea name="message" required rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                                      placeholder="Notification message"></textarea>
                        </div>
                        <button type="submit"
                                class="w-full bg-purple-600 text-white py-2 px-4 rounded-lg hover:bg-purple-700 transition duration-200 font-semibold">
                            Send to User
                        </button>
                    </form>
                    <div id="send-user-result" class="mt-4"></div>
                </div>

                <!-- Send with Custom Data -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800">🎯 Send with Custom Data</h2>
                    <form id="send-with-data-form">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Title</label>
                            <input type="text" name="title" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                                   placeholder="Notification Title">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Message</label>
                            <textarea name="message" required rows="2"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                                      placeholder="Notification message"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Custom Data</label>
                            <input type="text" name="custom_data"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                                   placeholder="Custom value">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Action</label>
                            <input type="text" name="action"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                                   placeholder="open_app, open_url, etc.">
                        </div>
                        <button type="submit"
                                class="w-full bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition duration-200 font-semibold">
                            Send with Data
                        </button>
                    </form>
                    <div id="send-data-result" class="mt-4"></div>
                </div>

                <!-- Get Devices -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800">📱 Get All Devices</h2>
                    <button id="get-devices-btn"
                            class="w-full bg-indigo-600 text-white py-2 px-4 rounded-lg hover:bg-indigo-700 transition duration-200 font-semibold mb-4">
                        Fetch Devices
                    </button>
                    <div id="devices-result" class="overflow-auto max-h-64"></div>
                </div>
            </div>

            <!-- Response Log -->
            <div class="bg-white rounded-lg shadow-md p-6 mt-6">
                <h2 class="text-xl font-semibold mb-4 text-gray-800">📋 Response Log</h2>
                <div id="response-log" class="bg-gray-50 rounded p-4 font-mono text-sm overflow-auto max-h-96">
                    <p class="text-gray-500">Responses will appear here...</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // IMPORTANT: Replace 'YOUR_APP_ID_HERE' with your actual OneSignal App ID
        window.OneSignalDeferred = window.OneSignalDeferred || [];
        OneSignalDeferred.push(async function(OneSignal) {
            await OneSignal.init({
                appId: "16d5b823-10ff-4e8c-a133-24003404ef5c", // Your OneSignal App ID
                notifyButton: {
                    enable: true,
                },
                allowLocalhostAsSecureOrigin: true
            });

            // Update status
            updateOneSignalStatus();
        });

        async function updateOneSignalStatus() {
            try {
                const isPushSupported = OneSignal.Notifications.isPushSupported();
                if (!isPushSupported) {
                    document.getElementById('subscription-status').textContent = 'Not Supported';
                    document.getElementById('permission-status').textContent = 'Not Supported';
                    return;
                }

                const permission = await OneSignal.Notifications.permissionNative;
                document.getElementById('permission-status').textContent = permission;

                const isSubscribed = await OneSignal.User.PushSubscription.optedIn;
                document.getElementById('subscription-status').textContent = isSubscribed ? 'Subscribed' : 'Not Subscribed';

                if (isSubscribed) {
                    const playerId = OneSignal.User.PushSubscription.id;
                    document.getElementById('player-id').textContent = playerId || 'Fetching...';
                }
            } catch (error) {
                console.error('Error updating status:', error);
            }
        }

        // Subscribe button
        document.getElementById('subscribe-btn').addEventListener('click', async () => {
            try {
                await OneSignal.Notifications.requestPermission();
                await OneSignal.User.PushSubscription.optIn();
                updateOneSignalStatus();
                logResponse('Subscription', { success: true, message: 'Successfully subscribed!' });
            } catch (error) {
                logResponse('Subscription Error', { success: false, message: error.message });
            }
        });

        // Unsubscribe button
        document.getElementById('unsubscribe-btn').addEventListener('click', async () => {
            try {
                await OneSignal.User.PushSubscription.optOut();
                updateOneSignalStatus();
                logResponse('Unsubscription', { success: true, message: 'Successfully unsubscribed!' });
            } catch (error) {
                logResponse('Unsubscription Error', { success: false, message: error.message });
            }
        });

        // Use My ID button
        document.getElementById('use-my-id').addEventListener('click', async () => {
            const playerId = OneSignal.User.PushSubscription.id;
            if (playerId) {
                document.querySelector('#send-to-user-form input[name="player_id"]').value = playerId;
            } else {
                alert('Player ID not available. Please subscribe first.');
            }
        });

        // CSRF Token setup
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Helper function to log responses
        function logResponse(action, data) {
            const log = document.getElementById('response-log');
            const timestamp = new Date().toLocaleTimeString();
            const entry = document.createElement('div');
            entry.className = 'mb-2 pb-2 border-b border-gray-200';
            entry.innerHTML = `
                <div class="text-xs text-gray-500">${timestamp} - ${action}</div>
                <pre class="text-xs mt-1">${JSON.stringify(data, null, 2)}</pre>
            `;
            log.insertBefore(entry, log.firstChild);
        }

        // Helper function to show result
        function showResult(elementId, success, message) {
            const element = document.getElementById(elementId);
            element.className = `mt-4 p-3 rounded ${success ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`;
            element.textContent = message;
        }

        // Send to All form
        document.getElementById('send-to-all-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                const response = await fetch('/notification/send-to-all', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(Object.fromEntries(formData))
                });
                
                const data = await response.json();
                logResponse('Send to All', data);
                showResult('send-all-result', data.success, data.message);
            } catch (error) {
                logResponse('Error', { success: false, message: error.message });
                showResult('send-all-result', false, 'Error: ' + error.message);
            }
        });

        // Send to User form
        document.getElementById('send-to-user-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                const response = await fetch('/notification/send-to-user', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(Object.fromEntries(formData))
                });
                
                const data = await response.json();
                logResponse('Send to User', data);
                showResult('send-user-result', data.success, data.message);
            } catch (error) {
                logResponse('Error', { success: false, message: error.message });
                showResult('send-user-result', false, 'Error: ' + error.message);
            }
        });

        // Send with Data form
        document.getElementById('send-with-data-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                const response = await fetch('/notification/send-with-data', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(Object.fromEntries(formData))
                });
                
                const data = await response.json();
                logResponse('Send with Data', data);
                showResult('send-data-result', data.success, data.message);
            } catch (error) {
                logResponse('Error', { success: false, message: error.message });
                showResult('send-data-result', false, 'Error: ' + error.message);
            }
        });

        // Get Devices button
        document.getElementById('get-devices-btn').addEventListener('click', async () => {
            try {
                const response = await fetch('/notification/devices');
                const data = await response.json();
                logResponse('Get Devices', data);
                
                const devicesResult = document.getElementById('devices-result');
                if (data.success && data.devices) {
                    devicesResult.innerHTML = `<pre class="text-xs">${JSON.stringify(data.devices, null, 2)}</pre>`;
                } else {
                    devicesResult.innerHTML = `<p class="text-red-600">${data.message}</p>`;
                }
            } catch (error) {
                logResponse('Error', { success: false, message: error.message });
                document.getElementById('devices-result').innerHTML = `<p class="text-red-600">Error: ${error.message}</p>`;
            }
        });
    </script>
</body>
</html>

