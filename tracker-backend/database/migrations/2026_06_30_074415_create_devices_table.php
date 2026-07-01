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
       Schema::create('devices', function (Blueprint $table) {
    $table->id();

    $table->string('device_uid')->unique();
    $table->string('child_name')->nullable();

    $table->string('phone_model')->nullable();
    $table->string('android_version')->nullable();
    $table->string('app_version')->nullable();

    $table->decimal('last_latitude',10,7)->nullable();
    $table->decimal('last_longitude',10,7)->nullable();

    $table->timestamp('last_seen')->nullable();

    $table->boolean('is_online')->default(false);

    $table->string('api_token',80)->unique();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
