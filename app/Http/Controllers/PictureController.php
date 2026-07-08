<?php

namespace App\Http\Controllers;

use App\Models\Picture;
use Illuminate\Http\Request;

class PictureController extends Controller
{
    public function destroy(Picture $picture)
    {
        $picture->delete();
        return '';
    }
}
