<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\PerformancebondPricing;

class CreatePerformancebondPricingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('performancebond_pricings', function (Blueprint $table) {
            $table->id();
            $table->decimal('lower_bound', 10, 2);
            $table->decimal('upper_bound', 10, 2);
            $table->decimal('cost', 10, 2);
            $table->enum('charge_type', PerformancebondPricing::TYPES);
            $table->decimal('discount', 10, 2)->default(0);
            $table->string('user_group_id');
            $table->string('unique_id')->unique();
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
        Schema::dropIfExists('performancebond_pricings');
    }
}
