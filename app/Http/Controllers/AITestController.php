<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AITestController extends Controller
{
    public function checkConnection()
    {
        $url = 'http://127.0.0.1:5000/health';  // Test avec /health (pas besoin de DB)

        try {
            $response = Http::timeout(2)->get($url);

            if ($response->successful()) {
                $data = $response->json();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Connection OK, IA engine responded in < 2s',
                    'payload' => $data,
                ], 200);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'API responded but not OK',
                'http_status' => $response->status(),
                'body' => $response->body(),
            ], $response->status());
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'IA engine unreachable',
                'details' => $e->getMessage(),
            ], 503);
        } catch (\Illuminate\Http\Client\RequestException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Request failed',
                'details' => $e->getMessage(),
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unexpected error',
                'details' => $e->getMessage(),
            ], 500);
        }
    }
}
