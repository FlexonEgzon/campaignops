<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_location', function (Blueprint $table) {
    $table->id();

    $table->foreignId('campaign_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->foreignId('location_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->unsignedSmallInteger('slots_per_day')->default(1);

    $table->timestamps();

    $table->unique(['campaign_id', 'location_id']);
});
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_location');
    }
};
