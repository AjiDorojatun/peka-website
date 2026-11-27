<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aspirations', function (Blueprint $table) {
            $table->id();
            $table->string('sender_name', 120);
            $table->string('business_name', 150)->nullable();
            $table->string('business_type', 60)->default('Pelaku UMKM');
            $table->string('city', 100);
            $table->string('contact_whatsapp', 30)->nullable();
            $table->string('category', 80)->index();
            $table->string('title', 200);
            $table->text('message');
            $table->string('status', 30)->default('baru')->index();
            $table->text('admin_response')->nullable();
            $table->unsignedInteger('upvotes')->default(0);
            $table->boolean('is_public')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aspirations');
    }
};
