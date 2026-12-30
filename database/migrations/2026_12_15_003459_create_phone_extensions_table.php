<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('phone_extensions', function (Blueprint $table) {
            $table->id();
            $table->string('department');
            $table->string('area_name');
            $table->string('floor')->nullable();
            $table->string('tower')->nullable();
            $table->string('extension_number');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phone_extensions');
    }
};