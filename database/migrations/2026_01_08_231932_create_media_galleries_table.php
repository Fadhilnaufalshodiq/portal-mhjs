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
        Schema::create('media_galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('category', [
                'Medical Operations',
                'Nursing',
                'Patient Safety QR',
                'Internal Audit',
                'Emergency & Critical',
                'Medical Outpatient',
                'Medical Check Up',
                'Patient Doctor Service',
                'Nuclear Medicine',
                'Laboratory',
                'Radiology',
                'Medical Rehabilitation',
                'Pharmacy',
                'Medical Record',
                'Nutrition & Dietetics',
                'Manager On Duty & BMO',
                'Clinical Research',
                'Hospital Information System',
                'Purchasing',
                'Patient Relation',
                'Customer Care',
                'IT Support',
                'Human Capital',
                'Training & Education Center',
                'Legal',
                'Business Office',
                'Commercial',
                'FMS & GA'
            ])->default('IT Support');
            $table->string('image_url');
            $table->date('event_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_galleries');
    }
};
