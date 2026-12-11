<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('status_incidents', function (Blueprint $table): void {
            $table->timestamp('public_suppressed_at')->nullable()->after('acknowledged_by_id');
            $table->foreignId('public_suppressed_by_id')->nullable()->after('public_suppressed_at')->constrained('users')->nullOnDelete();
            $table->string('public_suppression_reason', 500)->nullable()->after('public_suppressed_by_id');
            $table->index(['public_suppressed_at', 'site_id']);
        });
    }

    public function down(): void
    {
        Schema::table('status_incidents', function (Blueprint $table): void {
            $table->dropIndex(['public_suppressed_at', 'site_id']);
            $table->dropForeign(['public_suppressed_by_id']);
            $table->dropColumn(['public_suppressed_at', 'public_suppressed_by_id', 'public_suppression_reason']);
        });
    }
};
