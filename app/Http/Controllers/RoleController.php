<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        return view('roles.index');
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        return redirect()->route('roles.index');
    }

    public function edit($id)
    {
        return view('roles.edit');
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('roles.index');
    }

    public function destroy($id)
    {
        return redirect()->route('roles.index');
    }
}