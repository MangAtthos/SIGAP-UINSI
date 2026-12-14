<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Support\Menus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Send each role to the first page in its sidebar menu.
     */
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route(Menus::homeRoute($request->user()));
    }
}
