<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function changeLanguage(Request $request)
    {
        App::setLocale($request->lang);
        Session::put('locale', $request->lang);

        return response()->json(['success' => true]);
    }
}