<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('reference_code')->unique();   // e.g. SMR-ISR-001
            $table->string('country');                     // Israel, Armenia
            $table->string('country_code', 2);             // IL, AM
            $table->string('title');
            $table->string('category');                    // Caregiver, General Worker, Skilled Trade
            $table->text('summary');
            $table->text('description');
            $table->json('responsibilities')->nullable();
            $table->json('requirements')->nullable();
            $table->string('english_level')->nullable();
            $table->boolean('trc_assistance')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->string('status')->default('open');     // open | closed
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamp('posted_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacancies');
    }
};
