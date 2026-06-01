<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseInterface;

class HandleCors
{
    public function handle(Request $request, Closure $next)
    {
        if ($this->shouldHandle($request) && $this->isPreflightRequest($request)) {
            return $this->handlePreflightRequest();
        }

        $response = $next($request);

        if ($this->shouldHandle($request)) {
            $this->addCorsHeaders($response);
        }

        return $response;
    }

    protected function shouldHandle(Request $request): bool
    {
        return $request->hasHeader('Origin');
    }

    protected function isPreflightRequest(Request $request): bool
    {
        return $request->isMethod('OPTIONS') && $request->hasHeader('Access-Control-Request-Method');
    }

    protected function handlePreflightRequest(): Response
    {
        $response = new Response('', 204);

        return $this->addCorsHeaders($response);
    }

    protected function addCorsHeaders(mixed $response): mixed
    {
        if (isset($response->headers)) {
            $origin = request()->header('Origin');

            // Lista de origens permitidas (ajuste conforme seu front-end)
            $allowedOrigins = [
                'http://localhost:3000',
                'http://localhost:3001',
                'http://127.0.0.1:3000',
                env('FRONTEND_URL', 'http://localhost:3000')
            ];

            if (in_array($origin, $allowedOrigins)) {
                $response->headers->set('Access-Control-Allow-Origin', $origin);
                // Como agora usamos Bearer Token, não precisamos de credentials
                // $response->headers->set('Access-Control-Allow-Credentials', 'true');
            } else {
                $response->headers->set('Access-Control-Allow-Origin', '*');
            }

            $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
            $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, Accept');
            $response->headers->set('Access-Control-Max-Age', '3600');
            $response->headers->set('Access-Control-Expose-Headers', 'Authorization');
        }

        return $response;
    }
}
