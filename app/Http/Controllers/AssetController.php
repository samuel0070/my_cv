<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AssetController extends Controller
{
    //
    public function css($file)
    {
    $path = public_path('assets/css/' . $file);
    if (file_exists($path)) {
        return response()->file($path);
    } else {
        abort(404);
    }
    }

    public function js($file)
{
    $path = public_path('assets/js/' . $file);
    if (file_exists($path)) {
        return response()->file($path);
    } else {
        abort(404);
    }
}

}
