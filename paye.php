<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <link rel="stylesheet" href="css abazon accueil.css">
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
    <div class="main">
        <?php 

        ?>
    </div>
        <script>
        function toggleMenu() {
            document.getElementById("side-menu").classList.toggle("open");
        }

        document.querySelectorAll('#side-menu a').forEach(link => {
            link.addEventListener('click', () => {
                document.getElementById("side-menu").classList.remove("open"); <!-- = supprime la classe Open donc left n'est plus à 0 mais -250px = -->
            });
        });
    </script>
</body>
</html>