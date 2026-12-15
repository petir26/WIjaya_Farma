<?php

namespace Tests\Feature;

use App\Models\CustomerServiceMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CustomerServiceChatTest extends TestCase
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

    public function test_admin_can_view_and_reply_to_messages_from_different_clients(): void
    {
        $clientA = User::factory()->create(['name' => 'Pelanggan A']);
        $clientB = User::factory()->create(['name' => 'Pelanggan B']);

        $firstMessage = $this->actingAs($clientA)->postJson(route('client.customer-service.store'), [
            'message' => 'Pesan dari pelanggan A',
        ])->assertCreated()
            ->assertJsonPath('item.status', 'terkirim')
            ->assertJsonPath('item.admin_reply', null)
            ->json('item.id');
        $messageA = $this->actingAs($clientA)->postJson(route('client.customer-service.store'), [
            'message' => 'Pesan lanjutan dari pelanggan A',
        ])->assertCreated()->json('item.id');
        $this->actingAs($clientB)->postJson(route('client.customer-service.store'), [
            'message' => 'Pesan dari pelanggan B',
        ])->assertCreated();
        $messageB = $this->actingAs($clientB)->postJson(route('client.customer-service.store'), [
            'message' => 'Pesan lanjutan dari pelanggan B',
        ])->assertCreated()->json('item.id');

        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $this->actingAs($admin)
            ->get(route('admin.chat'))
            ->assertOk()
            ->assertSee('Pelanggan A')
            ->assertSee('Pelanggan B');
        $this->get(route('admin.chat.show', $clientA))
            ->assertOk()
            ->assertSee('Pesan dari pelanggan A')
            ->assertSee('Pesan lanjutan dari pelanggan A');

        $this->post(route('admin.chat.reply', $clientA), [
            'message_id' => $messageA,
            'reply' => 'Balasan untuk pelanggan A',
        ])->assertRedirect(route('admin.chat.show', $clientA).'#message-'.$messageA);

        $this->assertSame('Balasan untuk pelanggan A', CustomerServiceMessage::findOrFail($messageA)->admin_reply);
        $this->assertNull(CustomerServiceMessage::findOrFail($messageB)->admin_reply);
        $this->assertNull(CustomerServiceMessage::findOrFail($firstMessage)->admin_reply);
    }

    public function test_customer_service_chat_preserves_private_photo_attachments(): void
    {
        Storage::fake('local');
        $client = User::factory()->create();

        $response = $this->actingAs($client)->postJson(route('client.customer-service.store'), [
            'attachment' => UploadedFile::fake()->create('photo.jpg', 1, 'image/jpeg'),
        ])->assertCreated();

        $message = CustomerServiceMessage::findOrFail($response->json('item.id'));
        Storage::disk('local')->assertExists($message->attachment_path);
        $this->get(parse_url($response->json('item.attachment_url'), PHP_URL_PATH))->assertOk();

        $anotherClient = User::factory()->create();
        $this->actingAs($anotherClient)
            ->get(parse_url($response->json('item.attachment_url'), PHP_URL_PATH))
            ->assertNotFound();
    }
}
