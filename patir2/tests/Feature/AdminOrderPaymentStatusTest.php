<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminOrderPaymentStatusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function ($table): void {
                $table->string('role')->default('user');
            });
        }
    }

    public function test_processing_a_qris_order_marks_its_payment_as_paid(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $client = User::factory()->create();

        foreach (['diproses', 'dikirim', 'selesai'] as $status) {
            $order = $client->orders()->create([
                'order_number' => 'WF-'.strtoupper($status),
                'total_amount' => 25000,
                'status' => 'menunggu_pembayaran',
                'payment_method' => 'QRIS',
                'payment_status' => 'belum_dibayar',
            ]);

            $this->actingAs($admin)
                ->patch(route('admin.orders.status', $order), ['status' => $status])
                ->assertRedirect(route('admin.orders.show', $order));

            $this->assertSame('sudah_dibayar', $order->fresh()->payment_status);
        }
    }

    public function test_waiting_or_cancelled_qris_orders_are_marked_as_unpaid(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $client = User::factory()->create();

        foreach (['menunggu_pembayaran', 'dibatalkan'] as $index => $status) {
            $order = $client->orders()->create([
                'order_number' => 'WF-UNPAID-'.$index,
                'total_amount' => 25000,
                'status' => 'diproses',
                'payment_method' => 'QRIS',
                'payment_status' => 'sudah_dibayar',
            ]);

            $this->actingAs($admin)
                ->patch(route('admin.orders.status', $order), ['status' => $status])
                ->assertRedirect(route('admin.orders.show', $order));

            $this->assertSame('belum_dibayar', $order->fresh()->payment_status);
        }
    }
}
