<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index() {
        $projects = Project::with("user", "donnations")->get();
        return response()->json($projects);
    }

    public function store(Request $request) {
        $project = Project::create($request->all());

        return response()->json ( ["Message" => "Project created successfully", "project" => $project]);
    }

    public function show(int $id) {
        $project = Project::with("user", "donnations")->get()->findOrFail($id);
        return response()->json($project);
    }

    public function update(Request $request, int $id) {
        $project = Project::findOrFail($id);
        $project->title = $request->title;
        $project->description = $request->description;
        $project->save();

        return response()->json ( ["Message" => "Project updated successfully", "project" => $project]);
    }

    public function destroy(int $id) {
        $project = Project::findOrFail($id);
        $project->delete();
        return response()->json ( ["Message" => "Project deleted successfully"]);
    }
}
