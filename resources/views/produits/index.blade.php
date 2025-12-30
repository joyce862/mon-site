<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon site de vente</title>

<style>
    body{
        background-image: url("{{ asset('image/background.png') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
    width: 80%;          /* ou max-width */
    max-width: 1100px;   /* largeur max de la grille */
    margin: 0 auto;
}

.product {
    background: white;
    padding: 15px;
    border-radius: 10px;
box-shadow: 0 8px 20px rgba(0,0,0,0.25);
    text-align: center;
}

.product img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 8px;
}

.old-price {
    text-decoration: line-through;
    color: gray;
}

.new-price {
    color: red;
    font-weight: bold;
}
.order {
    text-align : center;
}
.header {
    background-color : white;
    padding: 5px 20px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.3);
    display: flex;
    border-radius: 10px;
    justify-content: flex-end; 
}
.menu-link {
    text-decoration: none;   /* supprime le soulignement */
    color: black;            /* couleur normale */
    font-weight: normal;     /* ou bold si tu veux */
    cursor: pointer;         /* montre que c'est cliquable */
    transition: color 0.2s;  /* animation douce au survol */
}
.promo-badge {
    background-color: red;   /* fond rouge */
    color: white;            /* texte blanc */
    font-size: 12px;
    padding: 3px 8px;
    border-radius: 4px;      /* coins arrondis */
    display: inline-block;
     transform: rotate(-20deg); 
    margin-bottom: 5px;
}
   
   .form-title {
    text-align: center;
    margin-bottom: 20px;
}

.form-container {
    max-width: 500px;
    margin: auto;
    background-color: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    /*margin-bottom: 5px;*/
    font-weight: bold;
    margin-right : 200px; 
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 8px;
    border-radius: 4px;
    border: 1px solid #ccc;
}

.form-group textarea {
    height: 100px;
    resize: none;
}

.form-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

.btn-submit {
    background-color: green;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
}

.btn-cancel {
    background-color: gray;
    color: white;
    padding: 8px 16px;
    border-radius: 4px;
    text-decoration: none;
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

</style>
</head>

<header class="header">
     @auth
        <p>Bonjour {{ auth()->user()->name }} 👋</p>      
    @else
        <a href="{{ route('login') }}">Se connecter</a>
        <a href="{{ route('register') }}">Créer un compte</a>
    @endauth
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

<h1 style="text-align:center;">~Nos Produits~</h1>

<div class="grid">

    <div class="product">
        <p> <span class="promo-badge">PROMO</span> </p>
        <h2>Produit 1</h2> 
        <img src="{{ asset('image/bureau.png') }}">
        <p>
            <span class="old-price">€50</span>
            <span class="new-price">€35</span>
        </p>
    </div>

    <div class="product">
        <p> <span class="promo-badge">PROMO</span> </p>
        <h2>Produit 2</h2>
        <img src="{{ asset('image/central.jpg') }}">
        <p>
            <span class="old-price">€200</span>
            <span class="new-price">€150</span>
        </p>
    </div>

    <div class="product">
        <p> <span class="promo-badge">PROMO</span> </p>
        <h2>Produit 3</h2>
        <img src="{{ asset('image/souris.png') }}">
        <p>
            <span class="old-price">€50</span>
            <span class="new-price">€30</span>
        </p>
    </div>
    
    <div class="product">
        <p> <span class="promo-badge">PROMO</span> </p>
        <h2>Produit 4</h2>
        <img src="{{ asset('image/pc.jpg') }}">
        <p>
            <span class="old-price">€150</span>
            <span class="new-price">€100</span>
        </p>
    </div>

</div>
<div class="order">

<h3 class="form-title">Mettez vos commentaires</h3>

<div class="form-container">
    <form method="POST" action="{{ route('commentaires.store') }}">
        @csrf

        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="Name" value="{{ old('Name', $commentaires->Name ?? '') }}"
                   required>
        </div>

        <div class="form-group">
            <label>Prénom</label>
            <input type="text" name="Firstname" value="{{ old('Firstname', $commentaires->Firstname ?? '') }}"
                   required>
        </div>

        <div class="form-group">
            <label>Commentaire</label>
            <textarea name="comment" value ="{{ old('comment', $commentaires->comment ?? '') }}" required></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">Envoyer</button>
            <a href="{{ route('produits.index') }}" class="btn-cancel">Annuler</a>
        </div>
    </form>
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
