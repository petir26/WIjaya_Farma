<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CustomerServiceMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomerServiceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $messages = $request->user()->customerServiceMessages()->oldest()->get();

        return response()->json(['messages' => $messages]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'message' => ['nullable', 'string', 'min:1', 'max:5000', 'required_without:attachment'],
            'attachment' => ['nullable', 'image', 'max:5120'],
        ]);

        $message = $request->user()->customerServiceMessages()->create([
            'message' => $data['message'] ?? 'Foto terlampir',
            'status' => 'terkirim',
            'attachment_path' => $request->file('attachment')?->store('customer-service-attachments/'.$request->user()->id, 'local'),
        ]);

        return response()->json([
            'message' => 'Pesan bantuan berhasil dikirim.',
            'item' => $message,
        ], 201);
    }

    public function attachment(Request $request, CustomerServiceMessage $message): StreamedResponse
    {
        abort_unless($message->user_id === $request->user()->id, 404);
        abort_unless($message->attachment_path && Storage::disk('local')->exists($message->attachment_path), 404);

        return Storage::disk('local')->response($message->attachment_path);
    }

    public function destroy(Request $request, CustomerServiceMessage $message): JsonResponse
    {
        abort_unless($message->user_id === $request->user()->id, 404);

        if ($message->status !== 'terkirim') {
            return response()->json(['message' => 'Pesan yang sudah ditangani tidak dapat dihapus.'], 422);
        }

        if ($message->attachment_path) {
            Storage::disk('local')->delete($message->attachment_path);
        }

        $message->delete();

        return response()->json(['message' => 'Pesan bantuan dihapus.']);
    }
}
