<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>

body{
margin:0;
font-family:Arial;
background:#0f172a;
color:white;
}

/* header */
header{
background:#22c55e;
padding:20px;
text-align:center;
font-size:22px;
font-weight:bold;
}

/* bouton retour */
.back{
padding:20px;
text-align:center;
}

.back a button{
background:#22c55e;
color:white;
border:none;
padding:10px 20px;
border-radius:8px;
cursor:pointer;
}

.back a button:hover{
background:#16a34a;
}

/* container */
.container{
padding:20px;
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

/* box */
.box{
background:#1e293b;
padding:20px;
border-radius:10px;
}

/* titles */
h2{
color:#22c55e;
}

/* item */
.item{
background:#0f172a;
padding:10px;
margin:10px 0;
border-radius:8px;
}

/* buttons */
button{
background:red;
color:white;
border:none;
padding:5px 10px;
border-radius:5px;
cursor:pointer;
}

a button{
background:#22c55e;
}

button:hover{
opacity:0.8;
}

</style>

</head>

<body>

<header>
🛠 Admin Dashboard
</header>

<!-- RETOUR -->
<div class="back">
    <a href="/projects">
        <button>⬅ Retour au site</button>
    </a>
</div>

<div class="container">

<!-- PROJETS -->
<div class="box">

<h2>📁 Projets ({{ $projects->count() }})</h2>

<a href="/projects/create">
    <button>➕ Ajouter projet</button>
</a>

@foreach($projects as $project)

<div class="item">

    <strong>{{ $project->title }}</strong>

    <br><br>

    <a href="/projects/{{ $project->id }}/edit">
        <button>Modifier</button>
    </a>

    <form method="POST" action="/projects/{{ $project->id }}" style="display:inline;">
        @csrf
        @method('DELETE')

        <button>Supprimer</button>
    </form>

</div>

@endforeach

</div>

<!-- MESSAGES -->
<div class="box">

<h2>📩 Messages ({{ $messages->count() }})</h2>

@foreach($messages as $msg)

<div class="item">

    <strong>{{ $msg->name }}</strong>

    <p>{{ $msg->email }}</p>

    <p>{{ $msg->message }}</p>

    <form method="POST" action="{{ route('messages.destroy', $msg->id) }}">
        @csrf
        @method('DELETE')

        <button>Supprimer</button>
    </form>

</div>

@endforeach

</div>

</div>

</body>
</html>