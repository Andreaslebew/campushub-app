<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KotaController extends Controller
{
    public function index(Request $request)
    {
        return $this->responFeed($request, 'Kota');
    }
}