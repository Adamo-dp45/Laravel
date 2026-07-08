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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            /*  - Dépuis laravel 10 pour la clé primaire 'id' il utilise des bigint 'bigIncrements' donc 
                    - 'user_id' = BIGINT UNSIGNED : Ce qui m'empêche de l'utiliser pour un champ pour en faire une relation, la solution est d'utiliser 'foreignId'

                $table->foreignId('from_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('to_id')->constrained('users')->cascadeOnDelete();

                -- Ou ..
            */
            $table->unsignedBigInteger('from_id');
            $table->unsignedBigInteger('to_id');
            $table->foreign('from_id', 'from')->references('id')->on('users')->onDelete('cascade'); // La clé va être sur le 'from_id' et on l'a nommé 'from'
            $table->foreign('to_id', 'to')->references('id')->on('users')->onDelete('cascade');

            $table->text('content');
            $table->timestamp('created_at')->useCurrent(); // 'useCurrent' pour la date courante
            $table->dateTime('read_at')->nullable(); // On vas le remplir manuellement
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
