<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter un projet</title>

<style>

body{
margin:0;
font-family:Arial;

/* fond image */
background-image:url("https://images.unsplash.com/photo-1555066931-4365d14bab8c");
background-size:cover;
background-position:center;
background-repeat:no-repeat;

/* centrage */
height:100vh;
display:flex;
justify-content:center;
align-items:center;

position:relative;
}

/* overlay vert */
body::before{
content:"";
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,255,120,0.18);
backdrop-filter:blur(6px);
}

/* FORMULAIRE (IMPORTANT) */
.form-box{
position:relative;
z-index:10;

background:rgba(0,0,0,0.6);
padding:30px;
border-radius:15px;
width:400px;
box-shadow:0 10px 30px rgba(0,0,0,0.5);
}

/* TITRE */
h1{
text-align:center;
color:#22c55e;
margin-bottom:20px;
}

/* INPUTS */
input, textarea{
width:100%;
padding:10px;
margin:10px 0;
border:none;
border-radius:8px;
outline:none;
background:white;
}

/* TEXTAREA */
textarea{
height:100px;
resize:none;
}

/* BUTTON */
button{
width:100%;
padding:12px;
background:#22c55e;
border:none;
color:white;
border-radius:8px;
cursor:pointer;
}

button:hover{
background:#16a34a;
}

/* LINK */
a{
display:block;
text-align:center;
margin-top:10px;
color:white;
text-decoration:none;
}


</style>

</head>

<body>

<div class="form-box">

<h1>Ajouter un projet</h1>

<form method="POST" action="/projects" enctype="multipart/form-data">
    @csrf

    <input type="text" name="title" placeholder="Titre du projet">

    <textarea name="description" placeholder="Description du projet"></textarea>

    <input type="file" name="image">

    <button type="submit">Ajouter</button>
</form>

<a href="/projects">← Retour</a>

</div>

</body>
</html>