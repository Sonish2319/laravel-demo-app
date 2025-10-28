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
        Schema::table('files', function (Blueprint $table) {
            $table->renameColumn('description', 'description_en');
            $table->text('description_np')->nullable();
            $table->renameColumn('sub_description', 'sub_description_en');
            $table->text('sub_description_np')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('files', function (Blueprint $table) {
            $table->renameColumn('description_en', 'description');
            $table->dropColumn('description_np');
            $table->renameColumn('sub_description_en', 'sub_description');
            $table->dropColumn('sub_description_np');
        });
    }
};
