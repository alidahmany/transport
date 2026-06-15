<?php require_once 'layout.php'; ?>

<div class="container">

    <h1>Tableau de bord Chauffeur</h1>

    <p>
        Bienvenue dans votre espace chauffeur.
    </p>

    <div class="dashboard">

        <div class="card">
            <h2>Mes trajets</h2>

            <a href="index.php?page=trajets">
                Voir mes trajets
            </a>
        </div>

        <div class="card">
            <h2>Mon planning</h2>

            <a href="index.php?page=trajets">
                Consulter
            </a>
        </div>

        <div class="card">
            <h2>Mes informations</h2>

            <a href="#">
                Voir profil
            </a>
        </div>

    </div>

    <br>

    <a href="index.php?page=logout">
        Déconnexion
    </a>

</div>

</main>
</body>
</html>