<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Portfolio Monica</title>

<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<style>


body{
margin:0;
font-family:Arial;
color:white;
background-image:url("https://images.unsplash.com/photo-1518770660439-4636190af475");
background-size:cover;
background-position:center;
background-attachment:fixed;
}

body::before{
content:"";
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.5);
backdrop-filter:blur(6px);
z-index:-1;
}

header{
text-align:center;
padding:80px 20px;
}

header h1{ font-size:45px; }
header p{ font-size:20px; }

.photo{
text-align:center;
margin-top:-40px;
}

.photo img{
width:260px;
height:320px;
border-radius:15px;
border:5px solid white;
object-fit:cover;
box-shadow:0 10px 30px rgba(0,0,0,0.4);
}

section{
max-width:1000px;
margin:40px auto;
padding:40px;
background:rgba(255,255,255,0.1);
border-radius:15px;
backdrop-filter:blur(10px);
}

h2{ text-align:center; }

.skills{
display:flex;
justify-content:center;
flex-wrap:wrap;
gap:15px;
}

.skill{
background:#6366f1;
padding:10px 20px;
border-radius:30px;
}

.projets{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:25px;
}

.carte{
background:white;
color:#333;
border-radius:15px;
overflow:hidden;
transition:0.4s;
}

.carte:hover{
transform:scale(1.05);
}

.carte img{
width:100%;
height:160px;
object-fit:cover;
}

.carte h3{ padding:10px; }
.carte p{ padding:0 10px 20px 10px; }

button{
background:#6366f1;
color:white;
border:none;
padding:10px 20px;
border-radius:30px;
cursor:pointer;
}

footer{
text-align:center;
padding:20px;
}
</style>

</head>

<body>

<header>
<h1>Monica Bambi</h1>
<p>Étudiante en Informatique | Développement Web</p>
</header>

<div class="photo">
<img src="{{ asset('images/photo.jpg') }}">
</div>

<section>
<h2>À propos de moi</h2>
<p style="text-align:center;max-width:700px;margin:auto;">
Passionnée par la technologie, je développe des applications modernes.
</p>
</section>

<section>
<h2>Compétences</h2>
<div class="skills">
<div class="skill">HTML</div>
<div class="skill">CSS</div>
<div class="skill">PHP</div>
<div class="skill">SQL</div>
<div class="skill">MERISE</div>
</div>
</section>

<section>
<h2>Mes Projets</h2>

<div class="projets">

@foreach($projects as $project)
    <div class="carte">

        <img src="{{ asset($project->image) }}" width="200">

        <h3>{{ $project->title }}</h3>
        <p>{{ $project->description }}</p>

        <a href="/projects/{{ $project->id }}/edit">
            <button>Modifier</button>
        </a>

        <form method="POST" action="/projects/{{ $project->id }}">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Tu es sûr de vouloir supprimer ce projet ?')">
    Supprimer
</button>
        </form>
    </div>
@endforeach

</div>

<div style="text-align:center;margin-top:20px;">
<a href="/projects/create">
<button>Ajouter un projet</button>
</a>
</div>
<div style="text-align:center;margin-top:10px;">
    <a href="/admin">
        <button style="
            background:#ef4444;
            margin-top:10px;
        ">
            🛠 Admin Dashboard
        </button>
    </a>
</div>

</section>

<section class="contact">
<h2>Contactez-moi</h2>

<a href="/contact">
<button>Envoyer un message</button>
</a>

</section>

<footer>
<p>©️ 2026 Monica Portfolio</p>
</footer>

</body>
</html>