<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            if (!Schema::hasColumn('visits', 'check_out_at')) {
                $table->timestamp('check_out_at')->nullable()->after('check_in_at');
            }

            // index optional
            // kalau kamu pernah bikin index sebelumnya, boleh hapus bagian ini
            $table->index(['status', 'check_in_at', 'check_out_at']);
        });
    }

    public function down(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            // drop index dulu kalau ada
            $table->dropIndex(['status', 'check_in_at', 'check_out_at']);

            if (Schema::hasColumn('visits', 'check_out_at')) {
                $table->dropColumn('check_out_at');
            }
        });
    }
};
