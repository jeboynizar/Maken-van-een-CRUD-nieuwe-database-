<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Projects;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;

class ProjectController extends Controller
{
    /**
     * Lijstweergave van alle projecten
     */
    public function index()
{
    $projects = Projects::all(); // of select('project_code','name')->get()
    return view('projects.index', compact('projects'));
}
public function authorize()
{
    return true;
}




    /**
     * Formulier om een nieuw project aan te maken
     */
    public function create()
    {
        return view('projects.create');
    }

    /**
     * Opslaan van een nieuw project (met custom request validatie)
     */
    public function store(StoreProjectRequest $request)
    {
        $project = Projects::create($request->validated());
        return redirect()->route('projects.index')->with('success', 'Project toegevoegd!');
    }

    /**
     * Detailweergave van een project
     */
    public function show(Projects $project)
    {
        return view('projects.show', compact('project'));
    }

    /**
     * Formulier om een project te bewerken
     */
    public function edit(Projects $project)
    {
        return view('projects.edit', compact('project'));
    }

    /**
     * Update een project (met custom request validatie)
     */
    public function update(UpdateProjectRequest $request, Projects $project)
    {
        $project->update($request->validated());
        return redirect()->route('projects.show', $project)->with('success', 'Project bijgewerkt!');
    }

    /**
     * Verwijder een project
     */
    public function destroy(Projects $project)
    {
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project verwijderd!');
    }
}
