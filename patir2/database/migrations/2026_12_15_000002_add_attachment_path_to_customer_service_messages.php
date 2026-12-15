<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_service_messages', function (Blueprint $table) {
            $table->string('attachment_path')->nullable()->after('message');
        });

        $consultations = DB::table('consultations')
            ->where('doctor_name', 'Customer Service')
            ->get(['id', 'user_id']);

        foreach ($consultations as $consultation) {
            $pendingMessageId = null;
            $messages = DB::table('consultation_messages')
                ->where('consultation_id', $consultation->id)
                ->orderBy('id')
                ->get(['sender_type', 'message', 'attachment_path', 'created_at', 'updated_at']);

            foreach ($messages as $message) {
                if ($message->sender_type === 'client') {
                    $pendingMessageId = DB::table('customer_service_messages')->insertGetId([
                        'user_id' => $consultation->user_id,
                        'message' => $message->message,
                        'attachment_path' => $message->attachment_path,
                        'status' => 'terkirim',
                        'created_at' => $message->created_at,
                        'updated_at' => $message->updated_at,
                    ]);
                } elseif ($message->sender_type === 'doctor' && $pendingMessageId !== null) {
                    DB::table('customer_service_messages')
                        ->where('id', $pendingMessageId)
                        ->update([
                            'admin_reply' => $message->message,
                            'status' => 'dibalas',
                            'updated_at' => $message->updated_at,
                        ]);
                    $pendingMessageId = null;
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('customer_service_messages', function (Blueprint $table) {
            $table->dropColumn('attachment_path');
        });
    }
};
