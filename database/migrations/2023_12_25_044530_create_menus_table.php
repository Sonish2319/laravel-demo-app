<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->integer('parent_id')->nullable();
            $table->boolean('status')->default(true);
            $table->string('url');
            $table->string('slug')->unique();
            $table->string('rank')->nullable();
            $table->boolean('is_child')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullable()->onDelete('set null');
            $table->timestamps();

            // $table->index('title');
            $table->index('status');
        });
    }


    public function down()
    {
        Schema::dropIfExists('menus');
    }
};
