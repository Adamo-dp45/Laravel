<?php

use App\Models\Category;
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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
        Schema::table('posts', function (Blueprint $table) { // On n'est dans une 'OneToMany' une categorie peut avoir plusieurs articles et un article peut avoir une seule categorie
            $table->foreignIdFor(Category::class)->nullable()->constrained()->cascadeOnDelete();
        }); // 'nullable' car j'ai déjà des articles dans ma table, on indique ici que nos articles n'ont pas forcement besoin de catégorie
    }

    /**
     * Si on veut venir en arrière
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeignIdFor(Category::class);
        });
    }
};
