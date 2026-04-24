<h1>Modifier Projet</h1>

<form method="POST" action="/projects/{{ $project->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $project->title }}">
    <br><br>

    <textarea name="description">{{ $project->description }}</textarea>
    <br><br>

    <button type="submit">Modifier</button>
</form>