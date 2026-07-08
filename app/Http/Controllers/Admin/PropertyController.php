<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PropertyFormRequest;
use App\Models\Option;
use App\Models\Picture;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class PropertyController extends Controller
{
    use AuthorizesRequests; // Permet d'utiliser ->authorize, on peut aussi le faire niveau de la route

    /*
        public function __construct() -- Va faire correspondre pour chacune des actions de notre controller une permission
        {
            $this->authorizeResource(Property::class, 'property');
        }

        public function changeOwner(User $user, Property $property) -- Permission personnel
        {
            return $user->isAdmin();
        }
    */

    /**
     * L'admin peut modifier l'auteur d'un article mais pas les autres
     * @param mixed $request
     */
    private function params($request)
    {
        $user = Auth::user();
        if($user->can('changeOwner', Property::class)) {
            $request->all();
        } else {
            $params = $request->except('user_id');
            $params['user_id'] = $user->id;
            return $params;
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.properties.index', [
            'properties' => Property::orderBy('created_at', 'desc')->paginate(25)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Auth::user()->can('create', Property::class);
        $property = new Property();
        // -- Pour préremplir les informations, on pourrait le faire manuellement mais ..
        $property->fill([
            'surface' => 40,
            'rooms' => 3,
            'bedrooms' => 1,
            'floor' => 0,
            'city' => 'Abidjan',
            'postal_code' => 3400,
            'sold' => false
        ]);
        // Option::pluck('id', 'name'); -- Va créer un tableau indexé par le nom et qui aura pour valeur un id
        return view('admin.properties.form', [
            'property' => $property, // Pour pouvoir partager la même vu que le edit
            'options' => Option::pluck('name', 'id')
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PropertyFormRequest $request)
    {
        $property = Property::create($request->validated());
        $property->attachFiles($request->validated('pictures'));
        $property->options()->sync($request->validated('options'));
        return to_route('admin.property.index')->with('success', 'Le bien à été crée');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Property $property)
    {
        // Auth::user()->can('delete', $property) -- Permission
        // dd($this->authorize('delete', $property)); -- L'avantage est qu'il throw une exception 403 This action is unauthorized
        // Auth::user()->can('viewAny', Property::class);

        return view('admin.properties.form', [
            'property' => $property,
            'options' => Option::pluck('name', 'id')
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PropertyFormRequest $request, Property $property)
    {
        $property->attachFiles($request->validated('pictures'));
        /* - Ou
            if($request->hasFile('pictures')) {
                foreach ($request->file('pictures') as $file) {
                }
            }
        */
        $property->options()->sync($request->validated('options'));
        $property->update($request->validated());
        return to_route('admin.property.index')->with('success', 'Le bien à été modifié');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Property $property): RedirectResponse
    {
        Picture::destroy($property->pictures()->pluck('id')); // La différence entre 'destroy' et 'delete' est que destroy dispatch les évènements
        $property->delete();
        return to_route('admin.property.index')->with('success', 'Le bien à été supprimé');
    }

}
