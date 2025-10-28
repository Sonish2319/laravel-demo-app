<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->string("fileable_id");
            $table->string("fileable_type");
            $table->string('title');
            $table->string('path');
            $table->text('description')->nullable();
            $table->text('sub_description')->nullable();
            $table->boolean('is_feature')->default(false);
            $table->boolean('is_slider')->default(false);
            $table->timestamps();

            $table->index('fileable_id');
            $table->index('fileable_type');
        });
    }

    public function down()
    {
        Schema::dropIfExists('files');
    }
};
