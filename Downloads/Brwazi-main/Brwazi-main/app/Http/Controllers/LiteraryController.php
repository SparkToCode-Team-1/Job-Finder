<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LiteraryController extends Controller
{
    public function index()
    {
        return view("literaryViwes.index");
    }
    public function allLitetaty()
    {
        return view("literaryViwes.allLitetaty");
    }
    public function book()
    {
        return view("literaryViwes.book");
    }
}
