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
    Schema::table('media_galleries', function (Blueprint $table) {
        $table->string('file_pdf')->nullable()->after('link');
    });
}

public function down(): void
{
    Schema::table('media_galleries', function (Blueprint $table) {
        $table->dropColumn('file_pdf');
    });
}
};
