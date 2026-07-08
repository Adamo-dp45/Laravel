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
        Schema::create('pictures', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->foreignIdFor(\App\Models\Property::class)->constrained(); // On ne fera pas de delete en cascade car on veut que quand on supprime un bien il y'ai une erreur au niveau de sql pour supprimer d'abord les images avant de supprimer les biens 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pictures');
    }
};
