<?php

namespace App\Http\Controllers;

use App\Models\CriticalIncident;
use App\Models\IncidentMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IncidentMessageController extends Controller
{
    public function index(CriticalIncident $incident): JsonResponse
    {
        $messages = $incident->messages()->with('user')->get()->map(fn ($m) => [
            'id' => $m->id,
            'user' => $m->user->name,
            'employee_id' => $m->user->employee_id,
            'role' => $m->user->role,
            'message' => $m->message,
            'created_at' => $m->created_at?->format('d M Y H:i:s'),
            'is_self' => $m->user_id === auth()->id(),
        ]);

        return response()->json($messages);
    }

    public function store(Request $request, CriticalIncident $incident): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $message = $incident->messages()->create([
            'user_id' => $request->user()->id,
            'message' => $validated['message'],
            'created_at' => now(),
        ]);

        return response()->json([
            'id' => $message->id,
            'user' => $request->user()->name,
            'employee_id' => $request->user()->employee_id,
            'role' => $request->user()->role,
            'message' => $message->message,
            'created_at' => now()->format('d M Y H:i:s'),
            'is_self' => true,
        ], 201);
    }
}
