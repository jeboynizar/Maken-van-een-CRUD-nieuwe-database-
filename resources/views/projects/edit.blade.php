<h1>Project bewerken</h1>

<form action="{{ route('projects.update', $project->id) }}" method="POST">
    @csrf
    @method('PUT')
    Code: <input type="text" name="project_code" value="{{ $project->project_code }}"><br>
    Naam: <input type="text" name="name" value="{{ $project->name }}"><br>
    <label>Status:</label>
<select name="status">
    <option value="planned" {{ $project->status == 'planned' ? 'selected' : '' }}>Planned</option>
    <option value="active" {{ $project->status == 'active' ? 'selected' : '' }}>Active</option>
    <option value="on_hold" {{ $project->status == 'on_hold' ? 'selected' : '' }}>On hold</option>
    <option value="completed" {{ $project->status == 'completed' ? 'selected' : '' }}>Completed</option>
    <option value="cancelled" {{ $project->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
</select>
<br>

    Startdatum: <input type="date" name="start_date" value="{{ $project->start_date }}"><br>
    <button type="submit">Bijwerken</button>
</form>
@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
