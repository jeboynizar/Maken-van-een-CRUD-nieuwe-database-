<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\Models\Sites;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSiteRequest;
use App\Http\Requests\UpdateSiteRequest;

class SiteController extends Controller
{
    /**
     * Lijstweergave van alle sites
     */
    public function index()
    {
        $sites = Sites::select('site_code', 'name')->get(); // Alleen de belangrijkste kolommen
        return view('sites.index', compact('sites'));
    }

    /**
     * Formulier om een nieuwe site aan te maken
     */
    public function create()
    {
        return view('sites.create');
    }
    public function authorize()
{
    return true;
}


    /**
     * Opslaan van een nieuwe site (met custom request validatie)
     */
  public function store(StoreSiteRequest $request)
{
    Sites::create($request->validated());
    return redirect()->route('sites.index')->with('success', 'Site toegevoegd!');
}



public function update(UpdateSiteRequest $request, Sites $site)
{
    $site->update($request->validated());
    return redirect()->route('sites.show', $site)->with('success', 'Site bijgewerkt!');
}


    /**
     * Detailweergave van een site
     */
    public function show(Sites $site)
    {
        return view('sites.show', compact('site'));
    }

    /**
     * Formulier om een site te bewerken
     */
    public function edit(Sites $site)
    {
        return view('sites.edit', compact('site'));
    }

    /**
     * Update een site (met custom request validatie)
     */
    
    /**
     * Verwijder een site
     */
    public function destroy(Sites $site)
    {
        $site->delete();
        return redirect()->route('sites.index')->with('success', 'Site verwijderd!');
    }
}
