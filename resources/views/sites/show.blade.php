<h1>{{ $site->name }}</h1>
<p>Code: {{ $site->site_code }}</p>
<p>Adres: {{ $site->address }}</p>

<a href="{{ route('sites.index') }}">Terug</a>
<a href="{{ route('sites.edit', $site->id) }}">Bewerk</a>
<form action="{{ route('sites.destroy', $site->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" onclick="return confirm('Weet je zeker dat je deze site wilt verwijderen?')">Verwijder</button>   