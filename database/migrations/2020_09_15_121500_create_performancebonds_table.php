<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePerformancebondsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('performancebonds', function (Blueprint $table) {
            $table->id();
            $table->string('tender_id');
            $table->decimal('charge');
            $table->decimal('indemnity_cost');
            $table->decimal('excise_duty');
            $table->decimal('total');
            $table->string('template_id');
            $table->string('unique_id');
            $table->string('created_by');
            $table->boolean('paid')->default(0);
            $table->string('status')->default('pending');
            $table->string('document')->nullable()->default(null);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('performancebonds');
    }
}
