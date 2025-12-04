<?php
/**
 * Quick OneSignal Configuration Test
 * Run: php test-onesignal-config.php
 */

// Load Laravel environment
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "\n🔍 OneSignal Configuration Check\n";
echo "================================\n\n";

$appId = config('one-signal.app_id');
$authorize = config('one-signal.authorize');
$authKey = config('one-signal.auth_key');

// Check App ID
echo "App ID: ";
if (empty($appId) || $appId === 'your_app_id_here') {
    echo "❌ NOT CONFIGURED\n";
} else if (strlen($appId) === 36 && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $appId)) {
    echo "✅ Valid UUID format\n";
    echo "   Value: $appId\n";
} else {
    echo "⚠️  MALFORMED (should be UUID format)\n";
    echo "   Current: $appId\n";
}

// Check REST API Key
echo "\nREST API Key (AUTHORIZE): ";
if (empty($authorize) || $authorize === 'your_authorize_token_here') {
    echo "❌ NOT CONFIGURED\n";
    echo "   Please add your REST API Key from OneSignal Dashboard\n";
} else if (strlen($authorize) > 20) {
    echo "✅ Configured\n";
    echo "   Length: " . strlen($authorize) . " characters\n";
} else {
    echo "⚠️  Seems too short\n";
}

// Check User Auth Key
echo "\nUser Auth Key: ";
if (empty($authKey) || $authKey === 'your_auth_key_here') {
    echo "❌ NOT CONFIGURED\n";
    echo "   Please add your User Auth Key from OneSignal Account Settings\n";
} else if (strlen($authKey) > 20) {
    echo "✅ Configured\n";
    echo "   Length: " . strlen($authKey) . " characters\n";
} else {
    echo "⚠️  Seems too short\n";
}

echo "\n================================\n";

// Overall status
if (!empty($appId) && $appId !== 'your_app_id_here' && 
    !empty($authorize) && $authorize !== 'your_authorize_token_here' &&
    !empty($authKey) && $authKey !== 'your_auth_key_here') {
    echo "✅ ALL CONFIGURED - Ready to test!\n";
} else {
    echo "⚠️  INCOMPLETE - Please add missing credentials\n\n";
    echo "Get your credentials from:\n";
    echo "1. REST API Key: OneSignal Dashboard → Settings → Keys & IDs\n";
    echo "2. User Auth Key: OneSignal Dashboard → Profile → Account & API Keys\n";
}

echo "\n";

