<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneController extends Controller
{

    public function index()
    {
        $items = Zone::orderBy('code')->get();

        return view('zones.index', compact('items'));
    }


    public function create()
    {
        $title = "Nouvelle zone";

        return view('zones.form', compact('title'));
    }


    public function store(Request $request)
    {

        $request->validate([
            'code' => 'required|unique:zones',
            'libelle' => 'required'
        ]);

        Zone::create($request->all());

        return redirect()->route('zones.index')
            ->with('success', 'Zone créée');
    }


    public function edit(Zone $zone)
    {
        $title = "Modifier zone";

        return view('zones.form', [
            'title' => $title,
            'zone' => $zone
        ]);
    }


    public function update(Request $request, Zone $zone)
    {

        $request->validate([
            'code' => 'required|unique:zones,code,' . $zone->id,
            'libelle' => 'required'
        ]);

        $zone->update($request->all());

        return redirect()->route('zones.index')
            ->with('success', 'Zone modifiée');
    }


    public function destroy(Zone $zone)
    {
        $zone->delete();

        return redirect()->route('zones.index')
            ->with('success', 'Zone supprimée');
    }
}