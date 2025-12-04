<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CountryService;
use Illuminate\Http\Request;

class ArtController extends Controller
{

    public function index()
    {
        return view("artViwes/index");
    }


}
