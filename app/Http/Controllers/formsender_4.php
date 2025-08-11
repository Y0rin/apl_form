<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use View;
class formsender_4 extends Controller
{
    public function index(): \Illuminate\Contracts\View\View
    {
        return view("Forms.spouse_form");
    }

    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        dd($request->all());
    }
}
