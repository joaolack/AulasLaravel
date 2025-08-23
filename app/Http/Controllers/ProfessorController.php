<?php

namespace App\Http\Controllers;

use App\Models\Professor;
use Illuminate\Http\Request;

class ProfessorController extends Controller
{
    public function index(){
        return view('professores.index');
    }

    public function create(){
        return view('professores.create');
    }

    public function store(Request $request){
        Professor::create($request->all());
        return redirect()->route('professores.index');
    }

    public function edit($professor){
        return view('professores.edit', compact ('professores'));
    }

    public function update(Request $request, $professor){
        $professor = Professor::findOrFail($professor);
        $professor->update($request->all());
        return redirect()->route('professores.index');
    }

    public function destroy($professor){
        $professor->delete();
        return redirect()->route('professores.index');
    }
}