#!/usr/bin/env php
<?php
/**
 * OneSignal Configuration Verification
 */

echo "\n🔍 Checking OneSignal Configuration...\n";
echo "=====================================\n\n";

// Read .env file directly
$envFile = __DIR__ . '/.env';
if (!file_exists($envFile)) {
    die("❌ .env file not found!\n");
}

$envContent = file_get_contents($envFile);
$envLines = explode("\n", $envContent);

$config = [];
foreach ($envLines as $line) {
    if (strpos($line, 'ONE_SIGNAL_') === 0) {
        list($key, $value) = explode('=', $line, 2);
        $config[trim($key)] = trim($value);
    }
}

// Check each configuration
echo "📋 Configuration Status:\n\n";

// App ID
if (isset($config['ONE_SIGNAL_APP_ID'])) {
    $appId = $config['ONE_SIGNAL_APP_ID'];
    echo "✅ ONE_SIGNAL_APP_ID: " . $appId . "\n";
    if (strlen($appId) === 36 && substr_count($appId, '-') === 4) {
        echo "   ✓ Valid UUID format\n";
    } else {
        echo "   ⚠️  Warning: Doesn't look like a valid UUID\n";
    }
} else {
    echo "❌ ONE_SIGNAL_APP_ID: NOT SET\n";
}

echo "\n";

// Authorize (REST API Key)
if (isset($config['ONE_SIGNAL_AUTHORIZE'])) {
    $auth = $config['ONE_SIGNAL_AUTHORIZE'];
    if ($auth === 'your_rest_api_key_here' || $auth === 'your_authorize_token_here') {
        echo "❌ ONE_SIGNAL_AUTHORIZE: NOT CONFIGURED (using placeholder)\n";
    } else {
        echo "✅ ONE_SIGNAL_AUTHORIZE: Configured (" . strlen($auth) . " chars)\n";
    }
} else {
    echo "❌ ONE_SIGNAL_AUTHORIZE: NOT SET\n";
}

echo "\n";

// Auth Key
if (isset($config['ONE_SIGNAL_AUTH_KEY'])) {
    $authKey = $config['ONE_SIGNAL_AUTH_KEY'];
    if ($authKey === 'your_auth_key_here' || $authKey === 'your_user_auth_key_here') {
        echo "❌ ONE_SIGNAL_AUTH_KEY: NOT CONFIGURED (using placeholder)\n";
    } else {
        echo "✅ ONE_SIGNAL_AUTH_KEY: Configured (" . strlen($authKey) . " chars)\n";
    }
} else {
    echo "❌ ONE_SIGNAL_AUTH_KEY: NOT SET\n";
}

echo "\n";

// URL
if (isset($config['ONE_SIGNAL_URL'])) {
    echo "✅ ONE_SIGNAL_URL: " . $config['ONE_SIGNAL_URL'] . "\n";
} else {
    echo "⚠️  ONE_SIGNAL_URL: Not set (will use default)\n";
}

echo "\n=====================================\n";

// Overall check
$appIdSet = isset($config['ONE_SIGNAL_APP_ID']) && strlen($config['ONE_SIGNAL_APP_ID']) === 36;
$authSet = isset($config['ONE_SIGNAL_AUTHORIZE']) && !in_array($config['ONE_SIGNAL_AUTHORIZE'], ['your_rest_api_key_here', 'your_authorize_token_here']);
$authKeySet = isset($config['ONE_SIGNAL_AUTH_KEY']) && !in_array($config['ONE_SIGNAL_AUTH_KEY'], ['your_auth_key_here', 'your_user_auth_key_here']);

if ($appIdSet && $authSet && $authKeySet) {
    echo "\n✅ ✅ ✅ ALL CONFIGURED CORRECTLY! ✅ ✅ ✅\n";
    echo "\nYou can now:\n";
    echo "1. Restart your server: php artisan serve\n";
    echo "2. Visit: http://localhost:8000/notification-test\n";
    echo "3. Send test notifications!\n\n";
} else {
    echo "\n⚠️  Configuration incomplete:\n";
    if (!$appIdSet) echo "   - App ID needs to be set\n";
    if (!$authSet) echo "   - REST API Key (AUTHORIZE) needs to be set\n";
    if (!$authKeySet) echo "   - User Auth Key needs to be set\n";
    echo "\n";
}

echo "\n";

