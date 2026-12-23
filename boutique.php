<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css abazon accueil.css">
    <title>Document</title>
</head>
<body>
    <header class="top-bar">
        <button class="menu-icon" onclick="toggleMenu()"><img src="image/icons8-menu.svg" id="burger"></button>
        <a href="projet Abazon.html" id="btn-logo">
            <img src="image/abazone_text.svg" class="logop">
            <img src="image/abazone_text_mobile.svg" class="logom">
        </a>
        <div class="search-bar">
            <img src="image/loupe.svg" id="loupe">
            <form action="barre_de_recherche.php" method="post" class="recherche">
                <input name="nom" placeholder="Rechercher sur Abazon" class="recherche"></input>
            </form>
        </div>
        <button class="favori"><img src="image/favorite.svg" id="caddie"></button>
        <button class="panier"><img src="image/cart.svg" id="caddie"></button>


        <nav id="side-menu" class="side-menu">
            <ul>
                <li><a href="index.html">Accueil</a></li>
                <li><a href="#footer">Panier</a></li>
                <li><a href="page1.html">Recherche</a></li>
                <li><a href="#Contacts">Favoris</a></li>
            </ul>
        </nav>
    </header>
    <div class="main-commande" id="main">
           
    </div>
</body>
<script>
    function creer(cat){
        
        for(let i =1 ; i<5;i++){
            const div =document.createElement("div")
            const img =document.createElement("img")
            const p =document.createElement("p")
            const b =document.createElement("button")
            document.getElementById("main").appendChild(div)
            div.appendChild(img)
            div.appendChild(p)
            div.appendChild(b)
            div.className ="dboutique"
            img.className = "iboutique"
            b.className = "bboutique"
            b.textContent= "ajouter au panier" 
            let prix = Math.floor(Math.random()*1000)/10
            img.src = "image/" +cat+i+".png"
            p.innerText =prix + "€"
            b.onclick = () =>ajpanier(prix)
        }
    }
    function ajpanier(prix){
        console.log(parseFloat(localStorage.getItem("total")))
        if (!Number.isNaN(parseFloat(localStorage.getItem("total")))){
            localStorage.setItem("total",Math.floor((prix +parseFloat(localStorage.getItem("total")))*100)/100)
        }
        else{
            console.log("afafa")
            localStorage.setItem("total",prix)
        }
    }
    creer("<?php echo($_POST["cat"]) ?>")
</script>
</html>