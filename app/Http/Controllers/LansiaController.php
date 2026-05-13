<?php

namespace App\Http\Controllers;

use App\Models\Lansia;
use Illuminate\Http\Request;

class LansiaController extends Controller
{
    public function index()
    {
        $data = Lansia::all();
        return view('lansia.index', compact('data'));
    }

    public function create()
    {
        return view('lansia.create');
    }

    public function store(Request $request)
    {
        Lansia::create($request->all());
        return redirect('/lansia');
    }

    public function edit($id)
    {
        $data = Lansia::find($id);
        return view('lansia.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        Lansia::find($id)->update($request->all());
        return redirect('/lansia');
    }

    public function destroy($id)
    {
        Lansia::destroy($id);
        return back();
    }
}