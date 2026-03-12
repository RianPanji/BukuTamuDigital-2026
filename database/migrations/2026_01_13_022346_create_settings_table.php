<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            $table->string('app_name')->default('Buku Tamu Digital');
            $table->string('institution_name')->default('Diskominfo Kabupaten Bogor');

            $table->string('logo_path')->nullable(); // storage path (public)
            $table->string('address')->nullable();

            $table->string('admin_email')->nullable();
            $table->string('admin_whatsapp')->nullable();

            $table->string('footer_text')->nullable();

            $table->timestamps();
        });

        // Seed 1 row default (id=1)
        \Illuminate\Support\Facades\DB::table('settings')->insert([
            'app_name' => 'Buku Tamu Digital',
            'institution_name' => 'Diskominfo Kabupaten Bogor',
            'footer_text' => '© ' . date('Y') . ' Diskominfo Kabupaten Bogor',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
