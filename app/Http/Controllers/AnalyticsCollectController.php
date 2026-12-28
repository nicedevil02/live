<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class AnalyticsCollectController extends Controller
{
    public function __construct(protected AnalyticsService $analytics)
    {
    }

    protected function decodePayload(Request $request): array
    {
        $raw = (string) $request->getContent();
        if (strlen($raw) > 4096) {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        return $request->all();
    }

    protected function isSameOrigin(Request $request): bool
    {
        $origin = (string) $request->headers->get('Origin', '');
        if ($origin === '') {
            return true;
        }

        $originHost = strtolower((string) parse_url($origin, PHP_URL_HOST));
        $reqHost = strtolower((string) $request->getHost());

        return $originHost !== '' && ($originHost === $reqHost || str_ends_with($originHost, '.talalive.ir') || $originHost === 'talalive.ir');
    }

    public function hit(Request $request)
    {
        if (!$this->isSameOrigin($request)) {
            return response()->noContent(403);
        }

        $payload = $this->decodePayload($request);
        $token = $this->analytics->recordPageView($payload, $request);

        if ($token === null) {
            return response()->noContent(204);
        }

        return response()->json(['ok' => true, 'id' => $token], 200);
    }

    public function ping(Request $request)
    {
        if (!$this->isSameOrigin($request)) {
            return response()->noContent(403);
        }

        $payload = $this->decodePayload($request);
        $this->analytics->recordHeartbeat($payload, $request);

        return response()->noContent(204);
    }

    public function event(Request $request)
    {
        if (!$this->isSameOrigin($request)) {
            return response()->noContent(403);
        }

        $payload = $this->decodePayload($request);
        $this->analytics->recordEvent($payload, $request);

        return response()->noContent(204);
    }
}
