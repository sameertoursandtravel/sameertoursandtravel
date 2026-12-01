<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('phone', 40);
            $table->string('email');
            $table->string('country_interested')->nullable();
            $table->string('position_interested')->nullable();
            $table->text('message')->nullable();
            $table->string('resume_path')->nullable();
            $table->string('resume_disk', 40)->nullable();
            $table->string('resume_original_name')->nullable();
            $table->foreignId('vacancy_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status')->default('new');      // new | contacted | closed
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
