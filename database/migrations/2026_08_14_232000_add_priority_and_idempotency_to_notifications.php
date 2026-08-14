<?php

use App\Enums\NotificationPriorityEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->enum('priority', NotificationPriorityEnum::values())
                ->default(NotificationPriorityEnum::NORMAL->value)
                ->after('status');
            $table->string('idempotency_key')->nullable()->unique()->after('priority');
        });

        Schema::table('user_notifications', function (Blueprint $table) {
            $table->timestamp('sent_at')->nullable()->after('status');
            $table->unique(['notification_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_notifications', function (Blueprint $table) {
            $table->dropUnique(['notification_id', 'user_id']);
            $table->dropColumn('sent_at');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropUnique(['idempotency_key']);
            $table->dropColumn(['priority', 'idempotency_key']);
        });
    }
};
