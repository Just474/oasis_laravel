<?php

namespace App\Http\Controllers;

use App\Models\CallRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CallRequestController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:100'],
            'phone'          => ['required', 'string', 'max:20'],
            'comment'        => ['nullable', 'string', 'max:1000'],
            'preferred_time' => ['nullable', Rule::in(['morning', 'afternoon', 'evening'])],
        ]);

        $callRequest = CallRequest::create($validated);

        return response()->json([
            'message' => 'Заявка успешно создана.',
            'data'    => $callRequest,
        ], 201);
    }

    /**
     * GET /api/callback-requests
     * Список заявок (только для авторизованных, например, admin).
     */
    public function index
    (
        Request $request
    ): JsonResponse
    {
        $requests = CallRequest::query()
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20);

        return response()->json($requests);
    }


    public function updateStatus
    (
        Request $request,
        CallRequest $callRequest
    ): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['new', 'in_progress', 'done', 'cancelled'])],
        ]);


        $callRequest->update($validated);

        $updated = CallRequest::find($callRequest->id);

        return response()->json([
            'message' => 'Статус обновлён.',
            'data'    => $updated,
        ]);
    }
}
