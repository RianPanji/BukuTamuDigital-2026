<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();

            // kode kunjungan yang ditampilkan ke tamu
            $table->string('code')->unique();

            // data tamu
            $table->string('guest_name');
            $table->string('guest_institution');
            $table->string('guest_phone');
            $table->string('guest_email')->nullable();
            $table->text('guest_address')->nullable();

            // tujuan
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();

            // tujuan/alasan
            $table->text('purpose');

            // bukti
            $table->string('photo_path')->nullable();      // file foto
            $table->string('signature_path')->nullable();  // file tanda tangan (image)

            // status
            $table->string('status')->default('diajukan'); // diajukan|diterima|ditolak|selesai

            // admin yang memproses (accept/reject/finish)
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();

            // alasan ditolak / catatan admin
            $table->text('admin_note')->nullable();

            // waktu selesai
            $table->timestamp('finished_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
