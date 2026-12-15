<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    private const STATUSES = [
        'menunggu_pembayaran' => 'Menunggu',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public function index(Request $request): View
    {
        $status = $request->query('status', 'semua');
        $orders = Order::query()
            ->with('user:id,name,email,phone', 'items', 'shipment')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = trim((string) $request->query('q'));
                $query->where(function ($query) use ($term): void {
                    $query->where('order_number', 'like', '%'.$term.'%')
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', '%'.$term.'%'));
                });
            })
            ->when(isset(self::STATUSES[$status]), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', ['orders' => $orders, 'activeStatus' => $status, 'statuses' => self::STATUSES]);
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items', 'shipment', 'prescriptions.product']);

        return view('admin.orders.show', ['order' => $order, 'statuses' => self::STATUSES]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
        ]);

        $order->update(['status' => $data['status']]);

        if ($order->payment_method === 'QRIS' && in_array($data['status'], ['diproses', 'dikirim', 'selesai'], true)) {
            $order->update(['payment_status' => 'sudah_dibayar']);
        } elseif ($order->payment_method === 'QRIS' && in_array($data['status'], ['menunggu_pembayaran', 'dibatalkan'], true)) {
            $order->update(['payment_status' => 'belum_dibayar']);
        }

        if ($order->shipment) {
            $shipmentStatus = match ($data['status']) {
                'dikirim' => 'dikirim',
                'selesai' => 'selesai',
                'dibatalkan' => 'dibatalkan',
                'diproses' => 'diproses',
                default => 'menunggu_verifikasi',
            };
            $order->shipment->update([
                'status' => $shipmentStatus,
                'shipped_at' => $data['status'] === 'dikirim' ? ($order->shipment->shipped_at ?? now()) : $order->shipment->shipped_at,
            ]);
        }

        return redirect()->route('admin.orders.show', $order)->with('status', 'Status pesanan berhasil diperbarui.');
    }
}
