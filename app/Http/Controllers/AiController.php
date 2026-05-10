<?php

namespace App\Http\Controllers;

use App\Services\AiAssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AiController extends Controller
{
    public function chat(Request $request, AiAssistantService $assistant): JsonResponse
    {
        $data = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $user = Auth::user();

        $result = $assistant->answer($data['message'], $user);

        return response()->json([
            'success' => true,
            'answer' => $result['answer'] ?? '',
        ]);
    }
}

