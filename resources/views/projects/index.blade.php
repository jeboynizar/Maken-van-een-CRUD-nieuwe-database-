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
    @foreach($projects as $project)
        <tr>
            <td>{{ $project->project_code }}</td>
            <td>{{ $project->name }}</td>
            <td>
                <a href="{{ route('projects.show', $project->id) }}">Details</a> |
                <a href="{{ route('projects.edit', $project->id) }}">Bewerken</a>
                <form action="{{ route('projects.destroy', $project->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Verwijderen</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
