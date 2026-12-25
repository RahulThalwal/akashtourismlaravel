<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Remembers where a visitor came from (UTM tags, Google Ads click id and an outside
 * referrer) so the enquiry they send later can be attributed. The first touch wins.
 * Nothing personal is read or stored here.
 */
class CaptureAttribution
{
    public const KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid'];

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && $request->hasSession() && ! $request->session()->has('attribution')) {
            $tags = collect(self::KEYS)
                ->mapWithKeys(fn ($key) => [$key => $this->clean($request->query($key))])
                ->filter();

            $referrer = $request->headers->get('referer');
            $isOutside = $referrer && parse_url($referrer, PHP_URL_HOST) !== $request->getHost();

            if ($tags->isNotEmpty() || $isOutside) {
                $request->session()->put('attribution', $tags->all() + [
                    // Scheme, host and path only: a query string can carry someone else's data.
                    'referrer' => $isOutside ? $this->stripQuery($referrer) : null,
                ]);
            }
        }

        return $next($request);
    }

    private function clean(mixed $value): ?string
    {
        return is_string($value) && $value !== '' ? mb_substr(strip_tags($value), 0, 150) : null;
    }

    private function stripQuery(string $url): string
    {
        $parts = parse_url($url);

        return mb_substr(($parts['scheme'] ?? 'https').'://'.($parts['host'] ?? '').($parts['path'] ?? ''), 0, 500);
    }
}
