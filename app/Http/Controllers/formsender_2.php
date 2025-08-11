<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use View;


class formsender_2 extends Controller
{
    public function index(): \Illuminate\Contracts\View\View
    {
    return view("Forms.employerform");

    }

    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        dd($request->all());
    }
}
