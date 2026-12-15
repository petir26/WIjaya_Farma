<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerServiceMessage;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomerServiceController extends Controller
{
    public function index(Request $request): View
    {
        $latestMessageIds = CustomerServiceMessage::query()
            ->selectRaw('MAX(id) as id')
            ->groupBy('user_id');

        $messages = CustomerServiceMessage::query()
            ->with('user:id,name,email')
            ->whereIn('id', $latestMessageIds)
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = trim((string) $request->query('q'));
                $query->where(function ($query) use ($term): void {
                    $query->where('message', 'like', '%'.$term.'%')
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', '%'.$term.'%'));
                });
            })
            ->when($request->query('status') === 'menunggu', fn ($query) => $query->where('status', 'terkirim'))
            ->when($request->query('status') === 'dibalas', fn ($query) => $query->where('status', 'dibalas'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.chat.index', compact('messages'));
    }

    public function show(User $user): View
    {
        $messages = $user->customerServiceMessages()->oldest()->get();

        return view('admin.chat.show', compact('user', 'messages'));
    }

    public function reply(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'message_id' => ['required', 'integer', 'exists:customer_service_messages,id'],
            'reply' => ['required', 'string', 'min:1', 'max:5000'],
        ]);

        $message = $user->customerServiceMessages()->findOrFail($data['message_id']);
        $message->update(['admin_reply' => trim($data['reply']), 'status' => 'dibalas']);

        return redirect()->route('admin.chat.show', $user)->withFragment('message-'.$message->id)
            ->with('status', 'Balasan chat berhasil dikirim.');
    }

    public function attachment(CustomerServiceMessage $message): StreamedResponse
    {
        abort_unless($message->attachment_path && Storage::disk('local')->exists($message->attachment_path), 404);

        return Storage::disk('local')->response($message->attachment_path);
    }
}
