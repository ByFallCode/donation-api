<?php

namespace App\Http\Controllers;

use App\Models\Donnation;
use Illuminate\Http\Request;

class DonnationController extends Controller
{
    public function index() {
        $donnations = Donnation::all();
        return response()->json($donnations);
    }

    public function store(Request $request) {
        $donnations = Donnation::create($request->all());
        return response()->json ( ["Message" => "Donnation created successfully", "donnation" => $donnations]);
    }

    public function show($id) {
        $donnation = Donnation::findOrFail($id);
        return response()->json($donnation);
    }

    public function update(Request $request, $id) {
        $donnation = Donnation::findOrFail($id);
        $donnation->amount = $request->amount;
        $donnation->save();
        return response()->json ( ["Message" => "Donnation updated successfully", "donnation" => $donnation]);
    }

    public function destroy($id) {
        $donnation = Donnation::findOrFail($id);
        $donnation->delete();
        return response()->json ( ["Message" => "Donnation deleted successfully"]);
    }
}
