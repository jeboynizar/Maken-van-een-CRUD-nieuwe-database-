<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\Models\Sites;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        $sites = Sites::all();
        return view('sites.index', compact('sites'));
    }

    public function create()
    {
        return view('sites.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'site_code' => 'required|string|max:255',
            'name'      => 'required|string|max:255',
            'address'   => 'required|string|max:255',
        ]);

        $site = Sites::create($validated);

        return redirect()->route('sites.index')
                         ->with('success', 'Site toegevoegd!');
    }

    public function show(Sites $site)
    {
        return view('sites.show', compact('site'));
    }

    public function edit(Sites $site)
    {
        return view('sites.edit', compact('site'));
    }

    public function update(Request $request, Sites $site)
    {
        $validated = $request->validate([
            'site_code' => 'required|string|max:255',
            'name'      => 'required|string|max:255',
            'address'   => 'required|string|max:255',
        ]);

        $site->update($validated);

        return redirect()->route('sites.show', $site)
                         ->with('success', 'Site bijgewerkt!');
    }

    public function destroy(Sites $site)
    {
        $site->delete();

        return redirect()->route('sites.index')
                         ->with('success', 'Site verwijderd!');
    }
}
