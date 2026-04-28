<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use App\Exports\CategoriesExport;
use App\Imports\CategoriesImport;
use Maatwebsite\Excel\Facades\Excel;

class CategorieController extends Controller
{

    public function index(Request $request)
    {
        $direction = $request->get('direction', 'asc');
        $sort = $request->get('sort', 'code');

        $items = \App\Models\Categorie::query()
            ->when($sort === 'code', fn($q) => $q->orderBy('code', $direction))
            ->get();

        return view('categories.index', compact('items', 'direction'));
    }

    public function create()
    {
        return view('categories.form', [
            'categorie' => new Categorie(),
            'title' => 'Ajouter une catégorie'
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:categories',
            'libelle' => 'required'
        ]);

        Categorie::create($request->all());

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie créée');
    }


    public function edit(Categorie $category)
    {
        return view('categories.form', [
            'categorie' => $category,
            'title' => 'Modifier catégorie'
        ]);
    }


    public function update(Request $request, Categorie $category)
    {
        $request->validate([
            'code' => "required|unique:categories,code,$category->id",
            'libelle' => 'required'
        ]);

        $category->update($request->all());

        return redirect()->route('categories.index')
            ->with('success', 'Catégorie modifiée');
    }


    public function destroy(Categorie $category)
    {
        $category->delete();

        return back()->with('success', 'Catégorie supprimée');
    }


    public function export()
    {
        return Excel::download(new CategoriesExport, 'categories.xlsx');
    }


    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new CategoriesImport, $request->file('file'));

        return redirect()->route('categories.index')
            ->with('success', 'Import réussi');
    }
}