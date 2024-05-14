<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SampleImageController extends Controller
{
    public function index($imagename)
    {
        return response()->file(public_path("/storage/uploads/course_imgs/$imagename"));
    }
}
