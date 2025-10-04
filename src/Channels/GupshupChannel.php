<?php

namespace Mkb\Ghupshup\Channels;

use Illuminate\Notifications\Notification;
use Mkb\Ghupshup\GupshupService;
use Mkb\Ghupshup\Messages\GupshupMessage;

class GupshupChannel
{
    protected GupshupService $gupshup;

    public function __construct(GupshupService $gupshup)
    {
        $this->gupshup = $gupshup;
    }

    /**
     * Send the given notification.
     *
     * @param  mixed  $notifiable
     * @param  \Illuminate\Notifications\Notification  $notification
     * @return void
     */
    public function send($notifiable, Notification $notification)
    {
        $method = 'to' . ucfirst(config('gupshup.channel_name', 'gupshup'));

        if (!method_exists($notification, $method)) {
            // Or throw an exception
            return;
        }

        $message = $notification->{$method}($notifiable);

        if (!$message instanceof GupshupMessage) {
            // Or throw an exception
            return;
        }

        $recipient = $message->recipient ?? $notifiable->routeNotificationFor(config('gupshup.channel_name', 'gupshup'), $notification);

        if (empty($recipient)) {
            // Or throw an exception
            return;
        }

        if ($message->isTemplate()) {
            $this->gupshup->sendTemplate($recipient, $message->content, $message->variables);
        } else {
            $this->gupshup->send($recipient, $message->content);
        }
    }
}
