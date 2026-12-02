<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sky_notes', function (Blueprint $table) {
            $table->id();
            $table->string('place');
            $table->string('condition');
            $table->date('for_date')->nullable();
            $table->boolean('changed_plan')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sky_notes');
    }
};
