<h1>Nieuwe Site</h1>

<form action="{{ route('sites.store') }}" method="POST">
    @csrf
    <label>Code:</label>
    <input type="text" name="site_code" required>
    <label>Naam:</label>
    <input type="text" name="name" required>
    <label>Adres:</label>
    <input type="text" name="address" required>
    <button type="submit">Opslaan</button>
</form>

<a href="{{ route('sites.index') }}">Terug</a>
@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
