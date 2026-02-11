<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ChatbotToken
{
    public function handle(Request $request, Closure $next)
    {
        $expected = config('services.chatbot.token');

        if (!$expected) {
            return response()->json(['error' => 'Chatbot token not configured'], 500);
        }

        $auth = (string) $request->header('Authorization', '');
        $token = null;

        if (str_starts_with($auth, 'Bearer ')) {
            $token = substr($auth, 7);
        }

        if (!$token || !hash_equals($expected, $token)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
