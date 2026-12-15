<?php

namespace App\Support;

use Illuminate\Routing\UrlGenerator;
use Illuminate\Routing\Route;

class RelativeUrlGenerator extends UrlGenerator
{
    /**
     * Format the given URL segments into a root-relative URL.
     *
     * The application can run behind a proxy that does not forward the
     * original host (for example a preview tunnel). Root-relative links and
     * form actions work on any host, so they are used everywhere.
     */
    public function format($root, $path, $route = null)
    {
        $url = parent::format($root, $path, $route);

        if (! preg_match('~^https?://~', $url)) {
            return '/'.ltrim($url, '/');
        }

        $parts = parse_url($url);
        $relative = $parts['path'] ?? '/';

        if (isset($parts['query'])) {
            $relative .= '?'.$parts['query'];
        }

        if (isset($parts['fragment'])) {
            $relative .= '#'.$parts['fragment'];
        }

        return '/'.ltrim($relative, '/');
    }
}
