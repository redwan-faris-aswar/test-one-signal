# OneSignal Laravel Test Project

A complete Laravel application setup for testing OneSignal push notifications with a beautiful testing dashboard and comprehensive tag management system.

## 📋 Prerequisites

- PHP >= 8.2
- Composer
- Node.js & NPM (optional, for asset compilation)
- OneSignal Account ([Sign up here](https://onesignal.com/))

## 🚀 Setup Instructions

### 1. Install Dependencies

```bash
composer install
```

### 2. Configure Environment

Copy the `.env` file and update the following OneSignal credentials:

```env
ONE_SIGNAL_URL=https://onesignal.com/api/v1/
ONE_SIGNAL_APP_ID=your_app_id_here
ONE_SIGNAL_AUTHORIZE=your_authorize_token_here
ONE_SIGNAL_AUTH_KEY=your_auth_key_here
ONE_SIGNAL_MUTABLE_CONTENT=true
```

**Where to find these values:**
- **App ID**: OneSignal Dashboard → Settings → Keys & IDs
- **Authorize Token**: OneSignal Dashboard → Settings → Keys & IDs (REST API Key)
- **Auth Key**: OneSignal Dashboard → Account & API Keys → User Auth Key

### 3. Generate Application Key & Setup Database

```bash
php artisan key:generate
php artisan migrate
php artisan db:seed --class=TagSeeder
```

This will:
- Generate your application key
- Create the tags and user_tags tables
- Seed 8 sample tags for testing

### 4. Update the Frontend App ID

Open both `resources/views/notification-test.blade.php` and `resources/views/tag-manager.blade.php` and replace `YOUR_APP_ID_HERE` with your actual OneSignal App ID:

```javascript
await OneSignal.init({
    appId: "your-actual-app-id-here",
    // ...
});
```

### 5. Start the Development Server

```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

## 🎯 Testing OneSignal

### Access the Testing Dashboard

Navigate to: `http://localhost:8000/notification-test`

### Features Available:

#### 1. **OneSignal Status Panel**
- View subscription status
- See your Player ID
- Check notification permissions
- Subscribe/Unsubscribe buttons

#### 2. **Send to All Users**
- Send notifications to all subscribed users
- Custom title and message
- Optional URL redirection

#### 3. **Send to Specific User**
- Send notifications to a specific Player ID
- Use your own Player ID for testing
- Custom title and message

#### 4. **Send with Custom Data**
- Send notifications with custom data payload
- Test custom actions
- Pass additional metadata

#### 5. **Get All Devices**
- Fetch list of all registered devices
- View device details and Player IDs

#### 6. **Response Log**
- Real-time logging of all API responses
- Debug information
- Timestamp tracking

#### 7. **Tag Manager** 🆕
- Access via the "🏷️ Tag Manager" button or `/tag-manager`
- Create and manage user tags
- Assign tags to players
- Send targeted notifications to tagged users
- Support for AND/OR conditions with multiple tags

## 📱 Testing Web Push Notifications

### Browser Requirements
- Chrome 42+
- Firefox 44+
- Safari 16+ (macOS 13+)
- Edge 17+

### Testing Locally
- For local testing, the app runs on `localhost` which is treated as secure
- For production, you **must** use HTTPS

### Steps to Test:
1. Open the testing dashboard at `/notification-test`
2. Click "Subscribe to Notifications" button
3. Accept the browser permission prompt
4. Your Player ID will appear in the status panel
5. Use any of the notification sending forms to test
6. Check the Response Log for API responses

## 🔧 Available API Endpoints

### Web Routes
```
GET  /notification-test                    - Testing Dashboard
GET  /tag-manager                          - Tag Management Dashboard

POST /notification/send-to-all             - Send to all subscribers
POST /notification/send-to-user            - Send to specific user
POST /notification/send-with-data          - Send with custom data
GET  /notification/devices                 - Get all devices
GET  /notification/view/{id}               - View specific notification

# Tag Management
GET  /tags                                 - Get all tags
POST /tags                                 - Create new tag
PUT  /tags/{id}                            - Update tag
DELETE /tags/{id}                          - Delete tag

# Player Tag Management
POST /player/tags/assign                   - Assign tag to player
POST /player/tags/remove                   - Remove tag from player
POST /player/tags/bulk-assign              - Bulk assign tags
GET  /player/{playerId}/tags               - Get player's tags

# Tag-based Notifications
POST /notification/send-to-tag             - Send to single tag
POST /notification/send-to-multiple-tags   - Send to multiple tags (AND/OR)
```

## 📦 Installed Packages

- **laravel/laravel** (v12.x) - Laravel Framework
- **ladumor/one-signal** (v0.4.1) - OneSignal PHP SDK for Laravel

## 🎨 Frontend Features

- Modern, responsive UI built with Tailwind CSS
- Real-time status updates
- Beautiful dashboard design
- Error handling and validation
- Response logging system

## 🔐 CSRF Protection

All POST requests include CSRF token protection. The token is automatically included in the frontend forms.

## 📝 Usage Examples

### Sending a Basic Notification

```php
use Ladumor\OneSignal\OneSignal;

$fields = [
    'included_segments' => ['All'],
    'contents' => ['en' => 'Hello World!'],
    'headings' => ['en' => 'Test Notification'],
];

$response = OneSignal::sendPush($fields);
```

### Sending to Specific User

```php
$fields = [
    'include_player_ids' => ['player-id-here'],
    'contents' => ['en' => 'Personal message'],
    'headings' => ['en' => 'Hi there!'],
];

$response = OneSignal::sendPush($fields);
```

### Sending with Custom Data

```php
$fields = [
    'included_segments' => ['All'],
    'contents' => ['en' => 'You have a new message'],
    'headings' => ['en' => 'New Message'],
    'data' => [
        'message_id' => 123,
        'action' => 'open_chat',
    ],
];

$response = OneSignal::sendPush($fields);
```

## 🐛 Troubleshooting

### Notifications Not Appearing?
1. Check browser permissions
2. Verify you're subscribed (check status panel)
3. Ensure OneSignal credentials are correct in `.env`
4. Check the Response Log for error messages
5. Verify App ID in the frontend JavaScript

### HTTPS Required Error?
- Use `php artisan serve` for local testing (localhost is allowed)
- For production, ensure your site uses HTTPS
- Check `allowLocalhostAsSecureOrigin: true` is set in OneSignal init

### API Errors?
- Verify your REST API Key in `.env`
- Check that App ID matches between backend and frontend
- Ensure you have permission to send notifications in OneSignal dashboard

## 🏷️ Tag System

This project includes a comprehensive tag management system for user segmentation.

### Quick Start with Tags

1. **Access Tag Manager**: Visit `/tag-manager`
2. **View Sample Tags**: 8 pre-seeded tags are available
3. **Create Custom Tags**: Use the "Create New Tag" form
4. **Assign to Players**: Assign tags to your player ID
5. **Send Targeted Notifications**: Use tag-based notification forms

### Sample Tags Included

- Premium Users
- Beta Testers
- VIP Members
- New Users
- Newsletter Subscribers
- Mobile App Users
- Active Shoppers
- Promotional Recipients

### Tag Features

- **Database Storage**: Tags stored locally with OneSignal sync
- **Bulk Operations**: Assign multiple tags at once
- **AND/OR Filtering**: Send to users with multiple tag combinations
- **Tag Values**: Support for custom tag values beyond boolean
- **Player Management**: View and manage tags per player

**Complete Documentation**: See [TAG_SYSTEM_DOCUMENTATION.md](./TAG_SYSTEM_DOCUMENTATION.md)

## 📚 Resources

- [OneSignal Documentation](https://documentation.onesignal.com/)
- [OneSignal Web SDK Reference](https://documentation.onesignal.com/docs/web-sdk-reference)
- [OneSignal Tags Guide](https://documentation.onesignal.com/docs/add-user-data-tags)
- [Laravel OneSignal Package](https://github.com/ladumor/one-signal)
- [Laravel Documentation](https://laravel.com/docs)
- [Tag System Documentation](./TAG_SYSTEM_DOCUMENTATION.md) (Included)

## 🤝 Contributing

This is a test project for OneSignal integration. Feel free to modify and extend it for your needs.

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🎉 Happy Testing!

If you encounter any issues or have questions, please refer to the OneSignal documentation or check the Response Log in the testing dashboard for detailed error messages.
