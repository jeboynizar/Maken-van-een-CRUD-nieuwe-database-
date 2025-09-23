<h1>Project details</h1>
<p><strong>Code:</strong> {{ $project->project_code }}</p>
<p><strong>Naam:</strong> {{ $project->name }}</p>
<p><strong>Status:</strong> {{ $project->status }}</p>
<p><strong>Startdatum:</strong> {{ $project->start_date }}</p>

<a href="{{ route('projects.index') }}">Terug naar lijst</a>
<a href="{{ route('projects.edit', $project->id) }}">Project bewerken</a>
<a href="{{ route('projects.show', $project->id) }}">Bekijk</a>
<form action="{{ route('projects.destroy', $project->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit">Verwijderen</button>            