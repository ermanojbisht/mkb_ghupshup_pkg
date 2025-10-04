<?php

namespace Mkb\Ghupshup\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static bool send(string $recipient, string $message)
 * @method static bool sendTemplate(string $recipient, string $template, array $variables = [])
 *
 * @see \Mkb\Ghupshup\GupshupService
 */
class Gupshup extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'gupshup';
    }
}
