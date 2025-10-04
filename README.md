# Gupshup for Laravel

A simple Laravel package to send WhatsApp messages via the Gupshup API.

## Installation

1.  If you haven't already, add the package's service provider to your `config/app.php` providers array:
    ```php
    'providers' => [
        // ...
        Mkb\Ghupshup\GupshupServiceProvider::class,
    ],
    ```

2.  Publish the configuration file:
    ```bash
    php artisan vendor:publish --provider="Mkb\Ghupshup\GupshupServiceProvider" --tag="config"
    ```

3.  Configure your `.env` file with your Gupshup credentials and desired settings:
    ```env
    # 'gupshup' to send real messages, 'log' to write to a log file.
    GUPSHUP_DRIVER=log

    # The name for the notification channel. Use 'whatsapp' for compatibility.
    GUPSHUP_CHANNEL_NAME=whatsapp

    # (Optional) The log channel to use when GUPSHUP_DRIVER=log.
    GUPSHUP_LOG_CHANNEL=whatsapp

    GUPSHUP_BASE_URL=https://media.smsgupshup.com/GatewayAPI/rest
    GUPSHUP_USERID=your_user_id
    GUPSHUP_PASSWORD=your_password
    ```

## Usage

### Using the Facade

You can send messages directly using the `Gupshup` facade.

**Sending a Raw Message:**
```php
use Mkb\Ghupshup\Facades\Gupshup;

Gupshup::send('919876543210', 'Hello from our Laravel app!');
```

**Sending a Template Message:**
```php
use Mkb\Ghupshup\Facades\Gupshup;

$template = "Hello {{1}}, your order {{2}} has been shipped.";
$variables = ['John Doe', '#12345'];

Gupshup::sendTemplate('919876543210', $template, $variables);
```

### Using as a Notification Channel

This is the recommended way to use the package.

1.  **Configure the Channel Name:** In your published `config/gupshup.php`, make sure the `channel_name` is set to the desired value (e.g., 'whatsapp').

2.  **Add Routing to Notifiable Model:** In your `User` model (or other notifiable model), add the `routeNotificationFor` method for your channel name.
    ```php
    // In app/Models/User.php
    public function routeNotificationForWhatsapp($notification)
    {
        return $this->phone_number; // Assumes you have a `phone_number` attribute
    }
    ```

3.  **Configure the Notification:** In your notification class, define the `via` method and a `toWhatsapp` method (or `to{ChannelName}` based on your config).

#### Best Practice: Application-Side Validation

It is highly recommended to perform validation within your notification class before handing the message off to the package. This keeps your application's business logic separate from the package's sending logic.

The following example shows how to use a local `App\Notifications\Messages\WhatsappMessage` class to validate parameters against a template defined in a config file (e.g., `config/whatsapp_templates.php`) before creating the final `GupshupMessage` for the package.

```php
// In app/Notifications/YourNotification.php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
// Import the package's message class
use Mkb\Ghupshup\Messages\GupshupMessage;
// Import your application's validation message class
use App\Notifications\Messages\WhatsappMessage as AppWhatsappMessage;

class YourNotification extends Notification
{
    use Queueable;

    // ... constructor and other methods

    public function via($notifiable)
    {
        // Use the channel name you configured
        return ['whatsapp'];
    }

    public function toWhatsapp($notifiable): ?GupshupMessage
    {
        $templatePath = 'whatsapp_templates.project_management.user_added_to_project';
        $params = [
            $this->actor->name,
            $this->project->project_name,
            $this->url,
        ];

        // 1. Use your app's message class for validation
        $appMessage = (new AppWhatsappMessage())
            ->template($templatePath)
            ->parameters($params);

        // 2. Validate and gracefully skip the channel on failure
        if (!$appMessage->validate()) {
            return null;
        }

        // 3. Get the final template string from your app's config
        $templateString = config($appMessage->template)['message'];

        // 4. Return the package's message object with the validated data
        return (new GupshupMessage())
            ->template($templateString, $appMessage->parameters);
    }
}
```
