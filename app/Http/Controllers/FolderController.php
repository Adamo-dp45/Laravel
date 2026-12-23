<?php

namespace App\Http\Controllers;

use App\Http\Requests\FolderCreateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class FolderController extends Controller
{
    public function index(Request $request)
    {
        // $directories = Storage::disk('public')->directories($request->query->get('parent')); -- Si le mode lazy-folder est activé 
        $directories = Storage::disk('public')->allDirectories(); // Les dossiers qui sont dans le storage
        return collect($directories)->map([$this, 'toArray']); // Permet de récupérer une collection à partir du tableau de directories
    }

    public function store(FolderCreateRequest $request)
    {
        $data = $request->validated();
        $path = ($data['parent'] ?? '') . '/' . $data['name'];
        $disk = Storage::disk('public');
        $disk->makeDirectory($path);
        return $this->toArray(trim($path, '/')); // On 'trim' pour être sûr de ne pas avoir de '/' au dévut ou à la fin du nom de dossier
    }

    public function delete(string $folder)
    {
        $disk = Storage::disk('public');
        $disk->deleteDirectory($folder);
        return response('', Response::HTTP_NO_CONTENT);
    }

    public function toArray(string $folder): array
    {
        $pathinfo = pathinfo($folder);
        return [
            'id' => $folder,
            'name' => $pathinfo['filename'],
            'parent' => $pathinfo['dirname'] === '.' ? null : $pathinfo['dirname']
        ];
    }
}
