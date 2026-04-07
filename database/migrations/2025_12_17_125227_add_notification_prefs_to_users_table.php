<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('notification_language', 5)->default('en');

            $table->boolean('notify_email_marketing')->default(true);
            $table->boolean('notify_sms_marketing')->default(true);
            $table->boolean('notify_whatsapp_marketing')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'notification_language',
                'notify_email_marketing',
                'notify_sms_marketing',
                'notify_whatsapp_marketing',
            ]);
        });
    }
};
