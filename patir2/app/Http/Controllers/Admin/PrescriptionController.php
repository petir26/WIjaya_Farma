<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Prescription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\HeaderUtils;

class PrescriptionController extends Controller
{
    public function show(Order $order, Prescription $prescription): BinaryFileResponse
    {
        abort_unless($prescription->order_id === $order->id, 404);
        abort_unless(Storage::disk('local')->exists($prescription->file_path), 404);

        return response()->file(Storage::disk('local')->path($prescription->file_path), [
            'Content-Type' => $prescription->mime_type,
            'Content-Disposition' => HeaderUtils::makeDisposition('inline', $prescription->original_name, Str::ascii($prescription->original_name)),
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function updateStatus(Request $request, Order $order, Prescription $prescription): RedirectResponse
    {
        abort_unless($prescription->order_id === $order->id, 404);

        $data = $request->validate([
            'verification_status' => ['required', Rule::in(['terverifikasi', 'ditolak'])],
        ]);

        $prescription->update(['verification_status' => $data['verification_status']]);

        return redirect()->route('admin.orders.show', $order)
            ->with('status', $data['verification_status'] === 'terverifikasi'
                ? 'Resep ditandai terverifikasi.'
                : 'Resep ditandai perlu diperiksa kembali.');
    }
}
