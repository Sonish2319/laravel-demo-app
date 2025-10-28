<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('configs', function (Blueprint $table) {
            $table->dropColumn('value');
            $table->text('value_en')->nullable();
            $table->text('value_np')->nullable();
        });
    }

    public function down()
    {
        Schema::table('configs', function (Blueprint $table) {
            $table->dropColumn(['value_en', 'value_np']);
            $table->text('value')->nullable();
        });
    }
};
