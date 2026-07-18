<?php

namespace App\Providers;

use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(MessageSending::class, function (MessageSending $event) {
            $cc = config('conference.mail.cc', []);

            if (! is_array($cc) || $cc === []) {
                return;
            }

            foreach ($cc as $address) {
                if (is_string($address) && $address !== '') {
                    $event->message->addCc($address);
                }
            }
        });
    }
}
