<h1>Nieuw project toevoegen</h1>

<form action="{{ route('projects.store') }}" method="POST">
    @csrf
    Code: <input type="text" name="project_code"><br>
    Naam: <input type="text" name="name"><br>
 Startdatum: <input type="date" name="start_date"><br>
  <label>Status:</label>
<select name="status">
    <option value="planned">Planned</option>
    <option value="active">Active</option>
    <option value="on_hold">On hold</option>
    <option value="completed">Completed</option>
    <option value="cancelled">Cancelled</option>
</select>
<br>




    <button type="submit">Opslaan</button>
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
