<?php require_once 'layout.php'; ?>

<div class="container">

    <h1>Gestion des réservations</h1>

    <form method="POST" action="index.php?page=reservations">

        <input
            type="number"
            name="user_id"
            placeholder="ID utilisateur"
            required
        >

        <input
            type="number"
            name="trajet_id"
            placeholder="ID trajet"
            required
        >

        <input
            type="number"
            name="nombre_passagers"
            placeholder="Nombre de passagers"
            min="1"
            required
        >

        <button type="submit">
            Ajouter une réservation
        </button>

    </form>

    <hr>

    <h2>Liste des réservations</h2>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Client</th>
            <th>Trajet</th>
            <th>Passagers</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>

        <?php foreach($reservations as $reservation): ?>

        <tr>

            <td><?= $reservation['id']; ?></td>

            <td>
                <?= $reservation['nom']; ?>
                <?= $reservation['prenom']; ?>
            </td>

            <td>
                <?= $reservation['lieu_depart']; ?>
                →
                <?= $reservation['destination']; ?>
            </td>

            <td><?= $reservation['nombre_passagers']; ?></td>

            <td><?= $reservation['statut']; ?></td>

            <td>
                <a href="index.php?page=reservations&delete=<?= $reservation['id']; ?>">
                    Supprimer
                </a>
            </td>

        </tr>

        <?php endforeach; ?>

    </table>

</div>

</main>
</body>
</html>