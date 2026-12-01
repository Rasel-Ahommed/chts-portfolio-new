<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ManualController extends Controller
{
    public function index()
    {
        $pageTitle = 'User Manual';
        return view('admin.manual.index', compact('pageTitle'));
    }
}
