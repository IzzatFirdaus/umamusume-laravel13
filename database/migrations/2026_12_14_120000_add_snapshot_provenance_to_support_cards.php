<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('support_cards', function (Blueprint $table): void {
            $table->string('snapshot_path')->nullable();
            $table->string('source_timezone')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('support_cards', function (Blueprint $table): void {
            $table->dropColumn(['snapshot_path', 'source_timezone']);
        });
    }
};
