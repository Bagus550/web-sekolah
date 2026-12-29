<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class TrustTunnelUrls
{
    /**
     * Middleware ini mendeteksi host dari request yang masuk
     * (misalnya URL ngrok atau tunnel lain) lalu mengatur
     * URL dasar Laravel agar semua asset/link ikut domain yang benar.
     *
     * Juga menambahkan header 'ngrok-skip-browser-warning' agar
     * ngrok free tidak menampilkan halaman peringatan saat browser
     * memuat sub-request (CSS, JS, gambar, dll.).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host   = $request->getHost();
        $scheme = $request->getScheme();

        $isLocalhost = in_array($host, ['localhost', '127.0.0.1', '::1']);

        if (! $isLocalhost) {
            // Override URL root agar asset(), url(), route() ikut domain tunnel
            $rootUrl = $scheme . '://' . $host;
            app('url')->forceRootUrl($rootUrl);
            URL::forceScheme($scheme);
        }

        /** @var Response $response */
        $response = $next($request);

        // Tambahkan header ini agar ngrok free melewatkan interstitial warning
        // untuk semua sub-request (CSS, JS, XHR, gambar, dll.)
        $response->headers->set('ngrok-skip-browser-warning', 'true');
        $response->headers->set('Access-Control-Allow-Origin', '*');

        return $response;
    }
}
