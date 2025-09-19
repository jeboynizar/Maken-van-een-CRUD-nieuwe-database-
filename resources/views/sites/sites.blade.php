<h1>Sites</h1>
<ul>
@foreach($sites as $site)
    <li>
        {{ $site->site_code }} - {{ $site->name }}
        <a href="{{ route('sites.show', $site->id) }}">Details</a>
    </li>
@endforeach
</ul>
<h1>Site Details</h1>
<p><strong>Code:</strong> {{ $site->site_code }}</p>
<p><strong>Naam:</strong> {{ $site->name }}</p>
<p><strong>Stad:</strong> {{ $site->city }}</p>
<p><strong>Land:</strong> {{ $site->country }}</p>
<p><strong>Beschrijving:</strong> {{ $site->description }}</p>  