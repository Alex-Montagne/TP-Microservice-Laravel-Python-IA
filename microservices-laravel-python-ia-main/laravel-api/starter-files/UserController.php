<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
    public function index()
    {
        $users = [
            ['id' => 1, 'name' => 'Alice Dupont', 'email' => 'alice@example.com'],
            ['id' => 2, 'name' => 'Bob Martin', 'email' => 'bob@example.com'],
            ['id' => 3, 'name' => 'Charlie Durant', 'email' => 'charlie@example.com'],
        ];

        return response()->json([
            'users' => $users
        ]);
    }

    public function predict(Request $request)
    {
        $data = $request->all();

        try {
            $response = Http::post('http://python-ai:8001/predict', $data);

            if ($response->successful()) {
                return response()->json($response->json());
            } else {
                return response()->json([
                    'error' => 'Erreur du service IA'
                ], $response->status());
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Service indisponible',
                'message' => $e->getMessage()
            ], 503);
        }
    }
}