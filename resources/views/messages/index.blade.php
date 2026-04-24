<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Messages</title>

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

/* container */
.container{
padding:30px;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:20px;
}

/* card message */
.card{
background:#1e293b;
padding:20px;
border-radius:12px;
box-shadow:0 10px 20px rgba(0,0,0,0.3);
transition:0.3s;
}

.card:hover{
transform:translateY(-5px);
}

/* titre */
.card h3{
color:#22c55e;
margin-bottom:10px;
}

/* email */
.email{
font-size:13px;
color:#94a3b8;
}

/* message */
.message{
margin-top:10px;
background:#0f172a;
padding:10px;
border-radius:8px;
color:#cbd5e1;
}

/* empty */
.empty{
text-align:center;
margin-top:50px;
color:#94a3b8;
}

/* bouton supprimer */
button{
margin-top:10px;
background:red;
color:white;
border:none;
padding:10px;
border-radius:6px;
cursor:pointer;
width:100%;
}

button:hover{
background:#b91c1c;
}

/* success message */
.success{
background:#22c55e33;
color:#22c55e;
padding:10px;
margin:20px;
text-align:center;
border-radius:8px;
font-weight:bold;
}

</style>

</head>

<body>

<header>
📩 Liste des Messages
</header>

<!-- MESSAGE SUCCESS -->
@if(session('success'))
    <div id="success-message" class="success">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(() => {
            const msg = document.getElementById('success-message');
            if (msg) {
                msg.style.transition = "0.5s";
                msg.style.opacity = "0";
                setTimeout(() => msg.remove(), 500);
            }
        }, 3000);
    </script>
@endif

<div class="container">

@if($messages->count() > 0)

    @foreach($messages as $msg)

        <div class="card">

            <h3>{{ $msg->name }}</h3>

            <p class="email">📧 {{ $msg->email }}</p>

            <div class="message">
                {{ $msg->message }}
            </div>

            <!-- 🗑 SUPPRESSION -->
            <form action="{{ route('messages.destroy', $msg->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit" onclick="return confirm('Tu es sûr de vouloir supprimer ce message ?')">
                    Supprimer
                </button>
            </form>

        </div>

    @endforeach

@else

    <p class="empty">Aucun message pour le moment 😢</p>

@endif

</div>

</body>
</html>