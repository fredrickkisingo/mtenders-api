<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBankIdToPerformancebondsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('performancebonds', function (Blueprint $table) {
             $table->string('bank_id')->nullable();
           $table->string('insurance_company_id')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('performancebonds', function (Blueprint $table) {
            $table->dropColumn('bank_id');
            $table->dropColumn('insurance_company_id');
        });
    }
}
