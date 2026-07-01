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
       Schema::create('location_histories', function (Blueprint $table) {

    $table->id();

    $table->foreignId('device_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->decimal('latitude',10,7);

    $table->decimal('longitude',10,7);

    $table->integer('battery')->nullable();

    $table->float('speed')->nullable();

    $table->timestamp('recorded_at');

    $table->timestamps();

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('location_histories');
    }
};
