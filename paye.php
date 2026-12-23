<!DOCTYPE html>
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
    <div class="main-commande" id="main">
        <h1>La commande a été éffectuée</h1>

        <p class="sub" id="sub">
        <?php 
            if($_POST["livrer"]) {
                echo"Votre colis sera livré dans ";
            }
            else {
                echo"Votre colis ne sera pas livré.";                
            }
            
        ?>
        </p>
        <script>
            let temps = 10
            async function lancer() {
                while(true){
                    const p =document.getElementById("sub")
                    p.textContent = `Votre colis arrivera dans ${temps} minutes.` 
                    await sleep(Math.floor(Math.random() * 10000))
                    message_erreur()
                    console.log("a")
                    temps+= Math.floor(Math.random() * 5)
                    
                }
            }
            async function sleep(ms) {
                await new Promise((resolve) => setTimeout(resolve, ms));
            }
            function message_erreur(){
                const lmessages = ["Votre colis a été retardé","Votre colis a été perdu","Votre colis a disparu","Le livreur a volé le colis","Abazone a volé le colis","Le colis a été emporté par les aliens","Le colis s'est échappé","Vous avez mangé votre colis"]
                const dmsg =document.createElement("div")
                const msg =document.createElement("p")
                dmsg.appendChild(msg)
                document.getElementById("main").appendChild(dmsg)
                msg.innerText = lmessages[Math.floor(Math.random()*7)]
                msg.className = "msgretard"
                dmsg.className = "dmsgretard"
                console.log("ab")

            }
            if (<?php echo($_POST["livrer"]) ?>){
                lancer()

            }
        </script>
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