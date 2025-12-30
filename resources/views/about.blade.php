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
    justify-content: flex-end; 
}

body{
        background-image: url("{{ asset('image/about.jpeg') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }
.menu-link {
    text-decoration: none;   /* supprime le soulignement */
    color: black;            /* couleur normale */
    font-weight: normal;     /* ou bold si tu veux */
    cursor: pointer;         /* montre que c'est cliquable */
    transition: color 0.2s;  /* animation douce au survol */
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
.css{
    text-align : center;
    color : white;
    font-size: 20px;
}
ul ol{
    list-style: none;      /* supprime les puces */
    padding: 0;
    margin: 0 auto;        /* centre la liste si elle a une largeur */
}
ul li,ol li{
    display: inline-block; /* met les éléments sur la même ligne */
    margin: 0 15px;        /* espace horizontal entre les li */
    color: white;          /* texte blanc */
    font-size: 20px;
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
</div>
</header>
<body>
   <div class="css">
        <p>Ici, on s’offre le meilleur des accessoires <br>
Moins cher et aussi performant que le neuf.</p>
        
        <h1>♠Nos missions</h1>
            <ul>
                <li>Rendre l'informatique accessible</li>
                <li>Proposer du matériel fiable à bon prix</li>
            </ul>
        <h1> ♠Pourquoi nous choisir</h1>
            <ol>
                <li>Produits de qualité</li>
                <li>Prix abordables</li>
                <li>Service client réactif (WhatsApp)</li>
                <li>Livraison rapide</li>
            </ol>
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
