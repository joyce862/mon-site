<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Site de Vente</title>
</head>
<style>
.header {
    background-color : white;
    padding: 5px 20px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.3);
    display: flex;
    border-radius: 10px;
    justify-content: flex-start; 
}
.menu-link {
    text-decoration: none;   /* supprime le soulignement */
    color: black;            /* couleur normale */
    font-weight: normal;     /* ou bold si tu veux */
    cursor: pointer;         /* montre que c'est cliquable */
    transition: color 0.2s;  /* animation douce au survol */
}
.logout{
    /*justify-content: ; */
    background-color: green;
    color: white;
    border: none;
    padding: 6px 14px;
    border-radius: 4px;
    cursor: pointer;
    position: fixed;   /* position fixe */
    top: 20px;         /* distance du haut */
    right: 20px;
}
body{
        background-image: url("{{ asset('image/accueil.jpeg') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        color : white
    }
    .whatsapp-float {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: #25D366;
    color: white;
    width: 55px;
    height: 55px;
    border-radius: 50%;
    text-align: center;
    line-height: 55px;
    font-size: 24px;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.4);
}
 h1{
     text-align: center;
}

.grid {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap; /* passe à la ligne sur petit écran */
}

.image-box {
    width: 220px;
    text-align: center;
}

.image-box img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.image-box p {
    margin-top: 10px;
    font-size: 18px;
    font-weight: bold;
}

</style>
<header class="header">
   <div>
    <nav>
        <ul>
            <a href="{{ route('welcome') }}" class="menu-link">Accueil</a>
            <a href="{{ route('produits.index') }}" class="menu-link">Voir les produits</a>
       <a href="{{ route('about') }}" class="menu-link">A propos</a>
        </ul>
    </nav>
    <form  method="POST" action="{{ route('logout') }}">
            @csrf
            <button class ="logout">Déconnexion</button>
        </form>
</div>
</header>

<body>

    <h1>Bienvenue sur Mon Site de Vente 🛒</h1>

<div class="grid">
    <div class="image-box">
        <!--img src="/images/laptop.jpg" alt="Ordinateur portable"-->
        <img src="{{ asset('image/ordi.jpeg') }}">
        <p>Ordinateur portable</p>
    </div>

    <div class="image-box">
        <img src="{{ asset('image/sourire.jpeg') }}">
        <p>Ambiance</p>
    </div>

    <div class="image-box">
        <img src="/image/utilisation.jpg" alt="Accessoires">
        <p>Utilisation</p>
    </div>

</div>
</body>

<footer>
    <div>
    <a href="https://wa.me/2290143225431?text=Bonjour%20je%20suis%20intéressé%20par%20vos%20produits" class="whatsapp-float" target="_blank">
    💬
</a>
</div>

</footer>
</html>
