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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->integer('rank')->nullable();
            $table->foreignId('document_type_id')->nullable();
            $table->foreignId('sub_document_type_id')->nullable();
            $table->boolean('status')->default(true);
            $table->boolean('is_marquee')->default(false);
            $table->json('published_date')->nullable();
            $table->json('expiry_date')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullable()->onDelete('set null');
            $table->timestamps();

            // $table->index('title');
            $table->index('document_type_id');
            $table->index('sub_document_type_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
