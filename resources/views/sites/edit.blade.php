<h1>Site bewerken</h1>

<form action="{{ route('sites.update', $site->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Code:</label>
    <input type="text" name="site_code" value="{{ $site->site_code }}" required>
    <label>Naam:</label>
    <input type="text" name="name" value="{{ $site->name }}" required>
    <label>Adres:</label>
    <input type="text" name="address" value="{{ $site->address }}" required>
    <button type="submit">Opslaan</button>
</form>

<a href="{{ route('sites.show', $site->id) }}">Terug</a>
@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
