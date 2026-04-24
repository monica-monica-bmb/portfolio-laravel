<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Contact</title>

<style>

body{
margin:0;
font-family:Arial;
background-image:url("https://images.unsplash.com/photo-1555066931-4365d14bab8c");
background-size:cover;
background-position:center;
background-repeat:no-repeat;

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
inset:0;
background:rgba(0,255,120,0.15);
}

/* box */
.form-box{
position:relative;
z-index:1;
background:rgba(0,0,0,0.65);
padding:30px;
border-radius:15px;
width:400px;
box-shadow:0 10px 30px rgba(0,0,0,0.6);
}

/* titre */
h1{
text-align:center;
color:#22c55e;
margin-bottom:20px;
}

/* textes */
label, p{
color:#d1fae5;
}

/* inputs */
input, textarea{
width:100%;
padding:10px;
margin:10px 0;
border:none;
border-radius:8px;
outline:none;
}

/* textarea */
textarea{
height:120px;
resize:none;
}

/* button */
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

/* link */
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

<h1>Contactez-moi</h1>

<!-- ✅ MESSAGE SUCCESS -->
@if(session('success'))
    <div id="alert" style="
        background: rgba(34,197,94,0.2);
        color: #22c55e;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
        text-align:center;
        font-weight: bold;
    ">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(() => {
            const alert = document.getElementById('alert');
            if(alert) alert.style.display = 'none';
        }, 3000);
    </script>
@endif

<!-- FORMULAIRE -->
<form method="POST" action="/contact">
    @csrf

    <label>Nom</label>
    <input type="text" name="name">

    <label>Email</label>
    <input type="email" name="email">

    <label>Message</label>
    <textarea name="message"></textarea>

    <button type="submit">Envoyer</button>
</form>

<a href="/projects">← Retour</a>

</div>

</body>
</html>