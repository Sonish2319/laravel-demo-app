<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LowBandwidthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);

        if (session('low_bandwidth')) {
            if ($response->headers->get('Content-Type') === 'text/html; charset=UTF-8') {
                $content = $response->getContent();

                $content = preg_replace(
                    '/<img[^>]+>/i',
                    '<div style="width:100%;height:200px;background-color:#ccc;text-align:center;line-height:200px;">Image not loaded</div>',
                    $content
                );

                $response->setContent($content);
            }
        }

        return $response;
    }
}
