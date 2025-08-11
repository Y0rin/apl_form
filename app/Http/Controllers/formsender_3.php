<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use View;

class formsender_3 extends Controller

{
    public function index(): \Illuminate\Contracts\View\View
    {        return view("Forms.income_deduction_form");}


  public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        dd($request->all());
    }
}
