<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>OneSignal Tag Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.onesignal.com/sdks/web/v16/OneSignalSDK.page.js" defer></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg shadow-lg p-6 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2">Tag Manager</h1>
                        <p class="text-indigo-100">Create and manage user tags for targeted notifications</p>
                    </div>
                    <a href="/notification-test" class="bg-white text-indigo-600 px-4 py-2 rounded-lg hover:bg-indigo-50 transition duration-200 font-semibold">
                        ← Back to Dashboard
                    </a>
                </div>
            </div>

            <!-- Player ID Status -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4 text-gray-800">Current Player</h2>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Your Player ID</p>
                        <p id="current-player-id" class="text-lg font-mono text-indigo-600">Not available - Please subscribe first</p>
                    </div>
                    <button id="load-player-tags-btn" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition duration-200">
                        Load My Tags
                    </button>
                </div>
                <div id="current-player-tags" class="mt-4"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Create New Tag -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800">🏷️ Create New Tag</h2>
                    <form id="create-tag-form">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Tag Name</label>
                            <input type="text" name="name" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                   placeholder="e.g., Premium Users">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Tag Key (OneSignal)</label>
                            <input type="text" name="key" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                   placeholder="e.g., premium_user">
                            <p class="text-xs text-gray-500 mt-1">Use lowercase letters, numbers, and underscores only</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Description (Optional)</label>
                            <textarea name="description" rows="2"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                      placeholder="Description of this tag"></textarea>
                        </div>
                        <button type="submit"
                                class="w-full bg-indigo-600 text-white py-2 px-4 rounded-lg hover:bg-indigo-700 transition duration-200 font-semibold">
                            Create Tag
                        </button>
                    </form>
                    <div id="create-tag-result" class="mt-4"></div>
                </div>

                <!-- Assign Tag to Player -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800">🎯 Assign Tag to Player</h2>
                    <form id="assign-tag-form">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Player ID</label>
                            <input type="text" name="player_id" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                                   placeholder="Player ID">
                            <button type="button" id="use-my-id-assign" class="text-sm text-purple-600 hover:text-purple-800 mt-1">
                                Use My Player ID
                            </button>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Select Tag</label>
                            <select name="tag_id" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">-- Select a Tag --</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Value (Optional)</label>
                            <input type="text" name="value"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                                   placeholder="Default: 1">
                        </div>
                        <button type="submit"
                                class="w-full bg-purple-600 text-white py-2 px-4 rounded-lg hover:bg-purple-700 transition duration-200 font-semibold">
                            Assign Tag
                        </button>
                    </form>
                    <div id="assign-tag-result" class="mt-4"></div>
                </div>

                <!-- Send to Tag -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800">📨 Send to Tag</h2>
                    <form id="send-to-tag-form">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Select Tag</label>
                            <select name="tag_id" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">-- Select a Tag --</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Title</label>
                            <input type="text" name="title" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                                   placeholder="Notification Title">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Message</label>
                            <textarea name="message" required rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                                      placeholder="Notification message"></textarea>
                        </div>
                        <button type="submit"
                                class="w-full bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700 transition duration-200 font-semibold">
                            Send Notification
                        </button>
                    </form>
                    <div id="send-to-tag-result" class="mt-4"></div>
                </div>

                <!-- Send to Multiple Tags -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800">📬 Send to Multiple Tags</h2>
                    <form id="send-to-multiple-tags-form">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Select Tags</label>
                            <div id="multiple-tags-checkboxes" class="border border-gray-300 rounded-lg p-3 max-h-40 overflow-y-auto">
                                <p class="text-sm text-gray-500">Loading tags...</p>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Condition</label>
                            <select name="condition" required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="AND">AND (User must have ALL selected tags)</option>
                                <option value="OR">OR (User must have ANY of the selected tags)</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Title</label>
                            <input type="text" name="title" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                                   placeholder="Notification Title">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Message</label>
                            <textarea name="message" required rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-orange-500"
                                      placeholder="Notification message"></textarea>
                        </div>
                        <button type="submit"
                                class="w-full bg-orange-600 text-white py-2 px-4 rounded-lg hover:bg-orange-700 transition duration-200 font-semibold">
                            Send Notification
                        </button>
                    </form>
                    <div id="send-to-multiple-tags-result" class="mt-4"></div>
                </div>
            </div>

            <!-- All Tags List -->
            <div class="bg-white rounded-lg shadow-md p-6 mt-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">📋 All Tags</h2>
                    <button id="refresh-tags-btn" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-200">
                        Refresh
                    </button>
                </div>
                <div id="tags-list" class="overflow-auto">
                    <p class="text-gray-500">Loading tags...</p>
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
        // OneSignal initialization
        window.OneSignalDeferred = window.OneSignalDeferred || [];
        OneSignalDeferred.push(async function(OneSignal) {
            await OneSignal.init({
                appId: "16d5b823-10ff-4e8c-a133-24003404ef5c", // Your OneSignal App ID
                notifyButton: {
                    enable: false,
                },
                allowLocalhostAsSecureOrigin: true
            });

            updatePlayerIdStatus();
        });

        async function updatePlayerIdStatus() {
            try {
                const isSubscribed = await OneSignal.User.PushSubscription.optedIn;
                if (isSubscribed) {
                    const playerId = OneSignal.User.PushSubscription.id;
                    document.getElementById('current-player-id').textContent = playerId || 'Fetching...';
                } else {
                    document.getElementById('current-player-id').textContent = 'Not subscribed - Please subscribe on main dashboard';
                }
            } catch (error) {
                console.error('Error updating status:', error);
            }
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        let allTags = [];

        // Helper functions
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

        function showResult(elementId, success, message) {
            const element = document.getElementById(elementId);
            element.className = `mt-4 p-3 rounded ${success ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`;
            element.textContent = message;
        }

        async function makeRequest(url, method = 'GET', body = null) {
            const options = {
                method,
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                }
            };
            
            if (body) {
                options.body = JSON.stringify(body);
            }
            
            try {
                const response = await fetch(url, options);
                const text = await response.text();
                
                // Check if response is HTML (error page)
                if (text.trim().startsWith('<')) {
                    console.error('Received HTML instead of JSON:', text.substring(0, 200));
                    throw new Error(`Server returned HTML error page. Status: ${response.status}`);
                }
                
                return JSON.parse(text);
            } catch (error) {
                console.error('Request failed:', error);
                throw error;
            }
        }

        // Load all tags
        async function loadTags() {
            try {
                const data = await makeRequest('/api/tags');
                allTags = data.tags || [];
                
                // Update tags list
                displayTagsList(allTags);
                
                // Update select dropdowns
                updateTagSelects(allTags);
                
                // Update multiple tags checkboxes
                updateMultipleTagsCheckboxes(allTags);
                
                logResponse('Load Tags', data);
            } catch (error) {
                logResponse('Error Loading Tags', { success: false, message: error.message });
            }
        }

        function displayTagsList(tags) {
            const container = document.getElementById('tags-list');
            if (tags.length === 0) {
                container.innerHTML = '<p class="text-gray-500">No tags found. Create your first tag!</p>';
                return;
            }
            
            container.innerHTML = `
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="text-left p-3">Name</th>
                            <th class="text-left p-3">Key</th>
                            <th class="text-left p-3">Description</th>
                            <th class="text-left p-3">Users</th>
                            <th class="text-left p-3">Status</th>
                            <th class="text-left p-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${tags.map(tag => `
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="p-3 font-semibold">${tag.name}</td>
                                <td class="p-3 font-mono text-sm">${tag.key}</td>
                                <td class="p-3 text-sm text-gray-600">${tag.description || '-'}</td>
                                <td class="p-3">${tag.user_tags ? tag.user_tags.length : 0}</td>
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded text-xs ${tag.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                        ${tag.is_active ? 'Active' : 'Inactive'}
                                    </span>
                                </td>
                                <td class="p-3">
                                    <button onclick="deleteTag(${tag.id})" class="text-red-600 hover:text-red-800 text-sm">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            `;
        }

        function updateTagSelects(tags) {
            const assignSelect = document.querySelector('#assign-tag-form select[name="tag_id"]');
            const sendSelect = document.querySelector('#send-to-tag-form select[name="tag_id"]');
            
            const options = tags.filter(tag => tag.is_active).map(tag => 
                `<option value="${tag.id}">${tag.name} (${tag.key})</option>`
            ).join('');
            
            assignSelect.innerHTML = '<option value="">-- Select a Tag --</option>' + options;
            sendSelect.innerHTML = '<option value="">-- Select a Tag --</option>' + options;
        }

        function updateMultipleTagsCheckboxes(tags) {
            const container = document.getElementById('multiple-tags-checkboxes');
            const activeTags = tags.filter(tag => tag.is_active);
            
            if (activeTags.length === 0) {
                container.innerHTML = '<p class="text-sm text-gray-500">No active tags available</p>';
                return;
            }
            
            container.innerHTML = activeTags.map(tag => `
                <label class="flex items-center space-x-2 mb-2">
                    <input type="checkbox" name="tag_ids" value="${tag.id}" class="rounded">
                    <span class="text-sm">${tag.name} <span class="text-gray-500">(${tag.key})</span></span>
                </label>
            `).join('');
        }

        // Create tag
        document.getElementById('create-tag-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                const data = await makeRequest('/api/tags', 'POST', Object.fromEntries(formData));
                logResponse('Create Tag', data);
                showResult('create-tag-result', data.success, data.message);
                
                if (data.success) {
                    e.target.reset();
                    loadTags();
                }
            } catch (error) {
                logResponse('Error', { success: false, message: error.message });
                showResult('create-tag-result', false, 'Error: ' + error.message);
            }
        });

        // Assign tag (backend handles everything)
        document.getElementById('assign-tag-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                const data = await makeRequest('/api/player/tags/assign', 'POST', Object.fromEntries(formData));
                logResponse('Assign Tag', data);
                showResult('assign-tag-result', data.success, data.message);
                
                if (data.success) {
                    e.target.reset();
                    // Refresh player tags if it's the current player
                    const currentPlayerId = OneSignal.User.PushSubscription.id;
                    if (currentPlayerId === formData.get('player_id')) {
                        document.getElementById('load-player-tags-btn').click();
                    }
                }
            } catch (error) {
                logResponse('Error', { success: false, message: error.message });
                showResult('assign-tag-result', false, 'Error: ' + error.message);
            }
        });

        // Send to tag
        document.getElementById('send-to-tag-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            try {
                const data = await makeRequest('/api/notification/send-to-tag', 'POST', Object.fromEntries(formData));
                logResponse('Send to Tag', data);
                showResult('send-to-tag-result', data.success, data.message);
            } catch (error) {
                logResponse('Error', { success: false, message: error.message });
                showResult('send-to-tag-result', false, 'Error: ' + error.message);
            }
        });

        // Send to multiple tags
        document.getElementById('send-to-multiple-tags-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const checkedTags = Array.from(document.querySelectorAll('input[name="tag_ids"]:checked')).map(cb => cb.value);
            
            if (checkedTags.length === 0) {
                showResult('send-to-multiple-tags-result', false, 'Please select at least one tag');
                return;
            }
            
            const payload = {
                tag_ids: checkedTags,
                condition: formData.get('condition'),
                title: formData.get('title'),
                message: formData.get('message')
            };
            
            try {
                const data = await makeRequest('/api/notification/send-to-multiple-tags', 'POST', payload);
                logResponse('Send to Multiple Tags', data);
                showResult('send-to-multiple-tags-result', data.success, data.message);
            } catch (error) {
                logResponse('Error', { success: false, message: error.message });
                showResult('send-to-multiple-tags-result', false, 'Error: ' + error.message);
            }
        });

        // Delete tag
        async function deleteTag(id) {
            if (!confirm('Are you sure you want to delete this tag?')) {
                return;
            }
            
            try {
                const data = await makeRequest(`/api/tags/${id}`, 'DELETE');
                logResponse('Delete Tag', data);
                
                if (data.success) {
                    loadTags();
                }
            } catch (error) {
                logResponse('Error', { success: false, message: error.message });
            }
        }

        // Use my player ID
        document.getElementById('use-my-id-assign').addEventListener('click', async () => {
            const playerId = OneSignal.User.PushSubscription.id;
            if (playerId) {
                document.querySelector('#assign-tag-form input[name="player_id"]').value = playerId;
            } else {
                alert('Player ID not available. Please subscribe first.');
            }
        });

        // Load player tags
        document.getElementById('load-player-tags-btn').addEventListener('click', async () => {
            const playerId = OneSignal.User.PushSubscription.id;
            if (!playerId) {
                alert('Player ID not available. Please subscribe first.');
                return;
            }
            
            try {
                const data = await makeRequest(`/api/player/${playerId}/tags`);
                logResponse('Load Player Tags', data);
                
                const container = document.getElementById('current-player-tags');
                if (data.success && data.tags.length > 0) {
                    container.innerHTML = `
                        <div class="flex flex-wrap gap-2">
                            ${data.tags.map(tag => `
                                <span class="inline-flex items-center bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">
                                    ${tag.name}
                                    <span class="ml-2 text-xs text-indigo-600">(${tag.value})</span>
                                </span>
                            `).join('')}
                        </div>
                    `;
                } else {
                    container.innerHTML = '<p class="text-sm text-gray-500">No tags assigned to this player</p>';
                }
            } catch (error) {
                logResponse('Error', { success: false, message: error.message });
            }
        });

        // Refresh tags
        document.getElementById('refresh-tags-btn').addEventListener('click', loadTags);

        // Load tags on page load
        window.addEventListener('DOMContentLoaded', loadTags);
    </script>
</body>
</html>

