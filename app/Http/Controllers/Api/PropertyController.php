<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PropertyCollection;
use App\Http\Resources\PropertyResource;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        /*
            - Par défaut quand on retourne un tableau laravel le converti en api avec d'autres informations comme la pagination, on peut l'utiliser dans la ressource en utilisant le ->paginate
            - return new PropertyCollection(Property::limit(5)->with('options')->get()); -- Une collection resource qui va agir comme un décorateur, va automatiquement chercher la ressource qui est liée et utiliser sa transformation et rajoute ceux qu'on a ajouter
        */
        return PropertyResource::collection(Property::limit(5)->with('options')->get()); // 'collection' permet de faire la serialization de chaque objet individuellement et renvoyer les données sous forme de tableau
    }

    public function show()
    {
        return new PropertyResource(Property::find(1));
    }

}
