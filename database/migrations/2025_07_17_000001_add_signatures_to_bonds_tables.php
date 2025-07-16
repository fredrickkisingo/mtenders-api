<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSignaturesToBondsTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bidbonds', function (Blueprint $table) {
            $table->string('signature1')->nullable();
            $table->string('signature1_name')->nullable();
            $table->string('signature1_title')->nullable();
            $table->string('signature2')->nullable();
            $table->string('signature2_name')->nullable();
            $table->string('signature2_title')->nullable();
        });

        Schema::table('performancebonds', function (Blueprint $table) {
            $table->string('signature1')->nullable();
            $table->string('signature1_name')->nullable();
            $table->string('signature1_title')->nullable();
            $table->string('signature2')->nullable();
            $table->string('signature2_name')->nullable();
            $table->string('signature2_title')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bidbonds', function (Blueprint $table) {
            $table->dropColumn('signature1');
            $table->dropColumn('signature1_name');
            $table->dropColumn('signature1_title');
            $table->dropColumn('signature2');
            $table->dropColumn('signature2_name');
            $table->dropColumn('signature2_title');
        });

        Schema::table('performancebonds', function (Blueprint $table) {
            $table->dropColumn('signature1');
            $table->dropColumn('signature1_name');
            $table->dropColumn('signature1_title');
            $table->dropColumn('signature2');
            $table->dropColumn('signature2_name');
            $table->dropColumn('signature2_title');
        });
    }
}
