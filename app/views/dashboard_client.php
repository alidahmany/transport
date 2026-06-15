<?php require_once 'layout.php'; ?>

<div class="container">

    <h1>Tableau de bord Client</h1>

    <p>
        Bienvenue dans votre espace client.
    </p>

    <div class="dashboard">

        <div class="card">
            <h2>Réserver un trajet</h2>

            <a href="index.php?page=reservations">
                Réserver
            </a>
        </div>

        <div class="card">
            <h2>Mes réservations</h2>

            <a href="index.php?page=reservations">
                Consulter
            </a>
        </div>

        <div class="card">
            <h2>Annuler une réservation</h2>

            <a href="index.php?page=reservations">
                Gérer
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