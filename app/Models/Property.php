<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\UploadedFile;

/**
 * @mixin IdeHelperProperty
 */
class Property extends Model
{
    use HasFactory, SoftDeletes;

    // public $timestamps = false; -- Si on ne veut pas les champs created_at et updated_at

    /*
        protected $casts = [ -- Pour définir maunellement comment vont être casté les choses
            'created_at' => 'string', -- On pourra l'utiliser de cette manière $property->created_at sinon on aura un objet de type date - Carbon de laravel, la date sera converti en chaîne de caractère
            'sold' => 'boolean' -- Car pour lui sold est un entier dans la base de donnée
        ];
    */

    protected $fillable = [
        'title',
        'description',
        'surface',
        'rooms',
        'bedrooms',
        'floor',
        'price',
        'city',
        'address',
        'postal_code',
        'sold'
    ];

    public function options(): BelongsToMany
    {
        return $this->belongsToMany(Option::class);
    }

    public function pictures(): HasMany
    {
        return $this->hasMany(Picture::class);
    }

    /**
     * 
     * @param UploadedFile[] $files
     */
    public function attachFiles(?array $files)
    {
        if($files === null) {
            return;
        }
        $pictures = [];
        foreach($files as $file) {
            if($file->getError()) {
                continue;
            }
            $filename = $file->store('properties/' . $this->id, 'public');
            /*
                $this->pictures()->create([
                    'filename' => $filename
                ]); -- Ou
            */

            // -- Redimensionnement -- //
            /*
                $manager = new ImageManager(new Driver());
                $image = $manager->read(Storage::disk('public')->path($path));
                $image->cover(800, 600);
                $image->save();
            */

            $pictures[] = [
                'filename' => $filename
            ];
        }
        if(count($pictures) > 0) {
            $this->pictures()->createMany($pictures);
        }
    }

    public function getPicture(): ?Picture
    {
        return $this->pictures[0] ?? null; // Ou pictures()->first()
    }

    /**
     * Scope
     */
    public function scopeAvailable(Builder $builder, bool $available = false): Builder
    {
        return $builder->where('sold', $available);
    }

    public function scopeRecent(Builder $builder): Builder
    {
        return $builder->orderBy('created_at', 'desc');
    }
}
