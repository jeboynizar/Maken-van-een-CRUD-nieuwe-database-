<h1>Sites</h1>
<a href="{{ route('sites.create') }}">Nieuwe Site toevoegen</a>

<ul>
    @foreach($sites as $site)
        <li>
            {{ $site->name }} ({{ $site->site_code }})
            <a href="{{ route('sites.show', $site->id) }}">Bekijk</a>
            <a href="{{ route('sites.edit', $site->id) }}">Bewerk</a>

            <form action="{{ route('sites.destroy', $site->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Verwijder</button>
            </form>
        </li>
    @endforeach
</ul>
