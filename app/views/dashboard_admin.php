<?php require_once 'layout.php'; ?>

<div class="container">

    <h1>Tableau de bord Administrateur</h1>

    <p>
        Bienvenue dans votre espace d'administration.
    </p>

    <div class="dashboard">

        <div class="card">
            <h2>Gestion des trajets</h2>

            <a href="index.php?page=trajets">
                Accéder
            </a>
        </div>

        <div class="card">
            <h2>Gestion des chauffeurs</h2>

            <a href="index.php?page=chauffeurs">
                Accéder
            </a>
        </div>

        <div class="card">
            <h2>Gestion des véhicules</h2>

            <a href="index.php?page=vehicules">
                Accéder
            </a>
        </div>

        <div class="card">
            <h2>Gestion des réservations</h2>

            <a href="index.php?page=reservations">
                Accéder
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