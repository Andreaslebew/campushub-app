<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KampusController extends Controller
{
    public function index(Request $request)
    {
        return $this->responFeed($request, 'Kampus');
    }
}