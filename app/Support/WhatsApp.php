<?php

namespace App\Support;

/**
 * wa.me links with a short prefilled message. The message may name a tour or place,
 * never anything about the visitor.
 */
class WhatsApp
{
    public static function link(?string $about = null, ?string $message = null): string
    {
        $text = $message ?? ($about
            ? "Hello, I would like to ask about the {$about}."
            : 'Hello, I would like to ask about a private tour.');

        return 'https://wa.me/'.config('site.whatsapp').'?text='.rawurlencode($text);
    }
}
