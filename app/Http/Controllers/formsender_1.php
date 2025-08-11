<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Formsender_1 extends Controller
{
    public function index()
    {
        return view("Forms.customerprofileform");
    }

    public function store(Request $request)
    {
     
        dd($request->all());
    }
}
