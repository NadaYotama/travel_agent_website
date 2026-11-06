<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('tour_package_vendor_service');
        Schema::dropIfExists('vendor_services');
        Schema::dropIfExists('vendors');
    }

    public function down(): void
    {
        Schema::create('vendors', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('company_name');
            $table->text('address')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });

        Schema::create('vendor_services', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            $table->string('name');
            $table->decimal('price', 14, 2);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index('type');
        });

        Schema::create('tour_package_vendor_service', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tour_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_service_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }
};
