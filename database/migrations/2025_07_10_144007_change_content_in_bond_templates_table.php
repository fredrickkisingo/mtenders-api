<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeContentInBondTemplatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bond_templates', function (Blueprint $table) {
            $table->longText('content')->nullable()->change();
        });
        Schema::table('insurance_companies', function (Blueprint $table) {
            $table->longText('physical_address')->nullable();
            $table->longText('postal_address')->nullable();
        });
        Schema::table('banks', function (Blueprint $table) {
            $table->longText('physical_address')->nullable();
            $table->longText('postal_address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

        Schema::table('bond_templates', function (Blueprint $table) {
            $table->text('content')->nullable()->change();
        });
        Schema::table('insurance_companies', function (Blueprint $table) {
            $table->dropColumn('physical_address');
            $table->dropColumn('postal_address');
        });
        Schema::table('banks', function (Blueprint $table) {
            $table->dropColumn('physical_address');
            $table->dropColumn('postal_address');
        });


    }
}
