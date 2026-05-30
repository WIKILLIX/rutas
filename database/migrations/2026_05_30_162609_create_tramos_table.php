<?php

use App\Models\Ruta;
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
        Schema::create('tramos', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Ruta::class, 'ruta_id');
            $table->unsignedInteger('sort_order');
            $table->string('origin_city');
            $table->string('destination_city');
            $table->unsignedInteger('distance_meters');
            $table->string('distance_text');
            $table->unsignedInteger('duration_seconds');
            $table->string('duration_text');
            $table->text('polyline')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tramos');
    }
};
