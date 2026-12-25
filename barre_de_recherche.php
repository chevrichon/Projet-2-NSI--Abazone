<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abazone - Recherche</title>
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
                <input name="nom" placeholder="Rechercher sur Abazone" class="recherche"></input>
            </form>
        </div>
        <div class="panier">
            <p id="total">0€</p>
        </div>
        <a href="panier.html">
            <img src="image/cart.svg" class="panier">
        </a>

        <!-- ============================
            Menu latéral caché
            Il apparaît seulement quand la classe "open" est ajoutée via JS
        ============================= -->
        <nav id="side-menu" class="side-menu">
            <ul>
                <li><a href="index.html">Accueil</a></li>
                <li><a href="panier.html">Panier</a></li>
                <li><a href="commande.html">Payer</a></li>
            </ul>
        </nav>
    </header>
    
    <p class="php_titre">
        <?php
            echo $_POST["nom"];
        ?>
         non trouvé !
    </p>
    <div class="séparation"></div>
    <p class="acpi">Autres catégories qui pourrais vous intéresser :</p>
    <div class="row">
        <div class="cat">
            <h3>Jeux de société :</h3>
            <div class="divimage">
                <img src="image/jeu de société1.png" class="image">
                <img src="image/jeu de société2.png" class="image">
            </div>
            <div class="divimage">
                <img src="image/jeu de société3.png" class="image">
                <img src="image/jeu de société4.png" class="image">
            </div>
        </div>
        <div class="cat">
            <h3>High-tech :</h3>
            <div class="divimage">
                <img src="image/high-tech1.png" class="image">
                <img src="image/high-tech2.png" class="image">
            </div>
            <div class="divimage">
                <img src="image/high-tech3.png" class="image">
                <img src="image/high-tech4.png" class="image">
            </div>
        </div>
        <div class="cat">
            <h3>Cuisine :</h3>
            <div class="divimage">
                <img src="image/cuisine1.png" class="image">
                <img src="image/cuisine2.png" class="image">
            </div>
            <div class="divimage">
                <img src="image/cuisine3.png" class="image">
                <img src="image/cuisine4.png" class="image">
            </div>
        </div>
        <div class="cat">
            <h3>Accessoires :</h3>
            <div class="divimage">
                <img src="image/accessoires1.png" class="image">
                <img src="image/accessoires2.png" class="image">
            </div>
            <div class="divimage">
                <img src="image/accessoires3.png" class="image">
                <img src="image/accessoires4.png" class="image">
            </div>
        </div>
    </div>
    <footer class="footer">
        <p class="pdp">&copy; 2026 Abazone. page créée par Nys Titouan.</p>
    </footer>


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
<script src="menu.js"></script>
</html>