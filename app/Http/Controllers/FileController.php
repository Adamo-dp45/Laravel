<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadFileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class FileController extends Controller
{
    public function index(Request $request)
    {
        $folder = $request->query->get('folder');
        $files = Storage::disk('public')->files($folder);
        return collect($files)
            ->filter(fn(string $file) => !str_starts_with($file, '.'))
            ->values()
            ->map([$this, 'toArray'])
        ;
    }

    public function store(UploadFileRequest $request)
    {
        $file = $request->file('file');
        $folder = $request->post('folder');
        $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME); 
        $path = $file->storeAs($folder, $filename . '_' . $file->hashName(), 'public'); // Pour envoyer mon fichier dans un dossier
        return $this->toArray($path);
    }

    public function delete(string $file)
    {
        $disk = Storage::disk('public');
        $disk->delete($file);
        return response('', Response::HTTP_NO_CONTENT);
    }

    public function toArray(string $file)
    {
        $info = pathinfo($file);
        $disk = Storage::disk('public');
        return [
            'id' => $file,
            'name' => $info['basename'],
            'url' => $disk->url($file),
            'folder' => $info['dirname'] === '.' ? null : $info['dirname'],
            'thumbnail' => $disk->url($file) // Si on utilise un système qui génère des miniatures
        ];
    }
}
