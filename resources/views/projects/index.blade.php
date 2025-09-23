<h1>Projecten</h1>
<a href="{{ route('projects.create') }}">+ Project toevoegen</a>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Code</th>
        <th>Naam</th>
        <th>Acties</th>
    </tr>
@foreach ($projects as $project)
    <p>{{ $project->project_code }} - {{ $project->name }}</p>

    <a href="{{ route('projects.edit', $project) }}">Bewerk</a>

    <form action="{{ route('projects.destroy', $project) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Verwijder</button>
    </form>
@endforeach



</table>
