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
        Schema::table('students', function (Blueprint $table) {
            $table->string('foto_url')->nullable()->after('gender');
            $table->boolean('sedang_ujian')->default(false)->after('foto_url');
            $table->integer('mismatch_count')->default(0)->after('sedang_ujian');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['foto_url', 'sedang_ujian', 'mismatch_count']);
        });
    }
};
