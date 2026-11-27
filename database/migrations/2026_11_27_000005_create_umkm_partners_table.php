<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkm_partners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->string('business_name', 150);
            $table->string('owner_name', 120);
            $table->string('business_scale', 40)->default('UMKM Mikro/Kecil');
            $table->string('sector', 80)->index();
            $table->string('city', 100);
            $table->string('whatsapp', 30);
            $table->string('instagram_or_web', 150)->nullable();
            $table->text('description');
            $table->string('status', 30)->default('pending')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm_partners');
    }
};
