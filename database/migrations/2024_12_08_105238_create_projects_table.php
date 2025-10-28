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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->string('project_code')->nullable();
            $table->string('project_leader')->nullable();
            $table->boolean('project_type')->default('0');
            $table->boolean('project_status')->default('0');
            $table->longText('description_eng')->nullable();
            $table->longText('description_np')->nullable();
            $table->boolean('status')->default(false);
            $table->json('start_date');
            $table->json('finish_date')->nullable();
            $table->timestamps();

            // $table->index('title');
            $table->index('project_code');
            $table->index('project_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
