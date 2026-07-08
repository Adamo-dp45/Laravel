<?php

use App\Models\Post;
use App\Models\Tag;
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
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps(); // On peut enlever car on n'a pas besoin de date de creation et modification d'un tag
        });
        Schema::create('post_tag', function (Blueprint $table) {
            $table->foreignIdFor(Post::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Tag::class)->constrained()->cascadeOnDelete();
            $table->primary(['post_id', 'tag_id']); // Vu que je n'ai pas besoin de champ id ici, on vas lui dire que la clé primaire sera une combinaison entre ..

            // Ou.. $table->integer('post_id')->unsigned()->index();
            // $table->foreign('post_id')->references('id')->on('posts')->onDelete('cascade'); -- Si un article est supprimer la liaison en sera de même
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_tag'); // Lorsqu'on souhaite faire cette opération en sens inverse, on lui demande de supprimer le post_tag - dropIfExists : Drop si elle existe
        Schema::dropIfExists('tags');
    }
};
