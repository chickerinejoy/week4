<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log; // Import the Log facade

class InventoryController extends Controller
{
    public function scan(Request $request)
    {
        try {
            $flaskServiceUrl = env('FLASK_SERVICE_URL', 'http://localhost:5001/rfid-scan');

            $response = Http::post($flaskServiceUrl, [
                'sku' => $request->sku,
                'product_name' => $request->product_name,
                'quantity' => $request->quantity,
                'status' => $request->status,
            ]);

            if ($response->successful()) {
                return response()->json([
                    'message' => 'Data sent to Flask service',
                    'flask_response' => $response->json()
                ]);
            } else {
                Log::error('Flask service error: ' . $response->status() . ' - ' . $response->body());
                return response()->json([
                    'error' => 'Failed to send data to Flask service',
                    'flask_error' => $response->json()
                ], $response->status());
            }

        } catch (\Exception $e) {
            Log::error('Error sending data to Flask service: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error communicating with Flask service',
                'exception' => $e->getMessage()
            ], 500);
        }
    }
}
