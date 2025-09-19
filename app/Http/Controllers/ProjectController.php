<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Projects;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Projects::select('project_code', 'name', 'id')->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_code' => 'required|unique:projects',
            'name' => 'required',
            'status' => 'required',
            'start_date' => 'required|date',
        ]);

        Projects::create($validated);

        return redirect()->route('projects.index')->with('success', 'Project toegevoegd!');
    }

    public function show(Projects $project)
    {
        return view('projects.show', compact('project'));
    }

    public function edit(Projects $project)
    {
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Projects $project)
    {
       $validated = $request->validate([
    'project_code' => 'required|unique:projects,project_code,' . ($project->id ?? 'NULL'),
    'name' => 'required',
    'status' => 'required|in:planned,active,on_hold,completed,cancelled',
    'start_date' => 'required|date',
]);


        $project->update($validated);

        return redirect()->route('projects.index')->with('success', 'Project bijgewerkt!');
    }

    public function destroy(Projects $project)
    {
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project verwijderd!');
    }
}
