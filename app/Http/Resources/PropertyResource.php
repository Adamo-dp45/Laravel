<?php

namespace App\Http\Resources;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property Property $resource
 */
class PropertyResource extends JsonResource
{
    // Pour changer le préfix "data": dans l'api
    public static $wrap = 'property'; // Fonctionne seulement pour le cas d'une valeur

    /**
     * Permet de choisir ce qu'on expose
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // $request->user()->can(); -- Pour une permission

        // return parent::toArray($request);
        return [
            'id' => $this->id, // Ou utiliser l'annotation et $this->resource->id
            'title' => $this->resource->title,

            // 'options' => OptionResource::collection($this->resource->options), -- $this->resource->options
            'options' => OptionResource::collection($this->whenLoaded('options')), // On ne veut l'exposer que quand elle est chargé, sera afficher si je précharge la relation au niveau de 'PropertyController'

            // 'price' => $this->when(false, $this->price), -- Condition - Prend en premier param une condition et ensuite la valeur - Va permettre d'afficher le champ en fonction
            $this->mergeWhen(true, [
                'price' => $this->price,
                'surface' => $this->surface
            ]),

            // WhenHas : Affiche l'information que si l'attribut existe
            // WhenNotNull : Affiche la valeur que si la valeur n'est pas null
            // mergeWhen : Condition et en second param un tableau de données
        ];
    }
}
