<?php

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
        Schema::table('face_logs', function (Blueprint $table) {
            $table->string('type')->default('initial_verification')->after('capture_path');
            $table->string('ref_path')->nullable()->after('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('face_logs', function (Blueprint $table) {
            $table->dropColumn(['type', 'ref_path']);
        });
    }
};
