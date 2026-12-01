<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class WidgetController extends Controller
{
    public function index()
    {
        $pageTitle = 'UI Widgets';
        return view('admin.widgets.index', compact('pageTitle'));
    }
}
