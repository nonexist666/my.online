<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreserveWindowMode
{
    /**
     * Keep the internal window frame flag across redirects.
     */
    public function handle(Request $request, Closure $next): Response
    {
        return self::preserve($next($request), $request);
    }

    /**
     * Append the window frame flag to redirect responses for window requests.
     */
    public static function preserve(Response $response, Request $request): Response
    {
        if (! self::isWindowRequest($request) || ! $response instanceof RedirectResponse) {
            return $response;
        }

        $response->setTargetUrl(self::appendWindowFlag($response->getTargetUrl()));

        return $response;
    }

    public static function isWindowRequest(Request $request): bool
    {
        return $request->query('_win') === '1' || $request->input('_win') === '1';
    }

    private static function appendWindowFlag(string $url): string
    {
        $parts = parse_url($url);

        if ($parts === false) {
            return $url;
        }

        parse_str($parts['query'] ?? '', $query);
        $query['_win'] = '1';

        $rebuilt = '';

        if (isset($parts['scheme'])) {
            $rebuilt .= $parts['scheme'].'://';
        }

        if (isset($parts['user'])) {
            $rebuilt .= $parts['user'];

            if (isset($parts['pass'])) {
                $rebuilt .= ':'.$parts['pass'];
            }

            $rebuilt .= '@';
        }

        if (isset($parts['host'])) {
            $rebuilt .= $parts['host'];
        }

        if (isset($parts['port'])) {
            $rebuilt .= ':'.$parts['port'];
        }

        $rebuilt .= $parts['path'] ?? '';
        $rebuilt .= '?'.http_build_query($query);

        if (isset($parts['fragment'])) {
            $rebuilt .= '#'.$parts['fragment'];
        }

        return $rebuilt;
    }
}
