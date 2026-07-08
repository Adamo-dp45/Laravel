<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PropertyCollection extends ResourceCollection // --
{
    // On peut lui spécifier manuellement la ressource à utiliser sinon il le fait automatiquement
    // public $collects = PropertyResource::class;

    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'data' => $this->collection,
            'links' => [
                'url' => 'https://grafikart.fr'
            ]
        ];
    }
}
