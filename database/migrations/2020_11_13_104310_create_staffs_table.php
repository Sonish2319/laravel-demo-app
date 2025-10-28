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
        Schema::create('staffs', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->boolean('status')->default(true);
            $table->foreignId('position_id')->nullable();
            $table->foreignId('designation_id')->nullable();
            $table->integer('rank')->nullable();
            $table->string('email')->nullable();
            $table->json('joined_date')->nullable();
            $table->json('exited_date')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullable()->onDelete('set null');
            $table->timestamps();

            $table->index('status');
            $table->index('position_id');
            $table->index('designation_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staffs');
    }
};
