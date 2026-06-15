<?php require_once 'layout.php'; ?>

<div class="container">

    <h1>Gestion des trajets</h1>

    <form method="POST" action="index.php?page=trajets">

        <input
            type="date"
            name="date_depart"
            required
        >

        <input
            type="time"
            name="heure_depart"
            required
        >

        <input
            type="text"
            name="lieu_depart"
            placeholder="Lieu de départ"
            required
        >

        <input
            type="text"
            name="destination"
            placeholder="Destination"
            required
        >

        <select name="type_transport" required>
            <option value="bus">Bus</option>
            <option value="camion">Camion</option>
            <option value="voiture">Voiture</option>
            <option value="navette">Navette</option>
        </select>

        <select name="statut" required>
            <option value="prevu">Prévu</option>
            <option value="en_cours">En cours</option>
            <option value="termine">Terminé</option>
            <option value="annule">Annulé</option>
        </select>

        <button type="submit">
            Ajouter un trajet
        </button>

    </form>

    <hr>

    <h2>Liste des trajets</h2>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Heure</th>
            <th>Départ</th>
            <th>Destination</th>
            <th>Type</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>

        <?php foreach($trajets as $trajet): ?>

        <tr>

            <td><?= $trajet['id']; ?></td>

            <td><?= $trajet['date_depart']; ?></td>

            <td><?= $trajet['heure_depart']; ?></td>

            <td><?= $trajet['lieu_depart']; ?></td>

            <td><?= $trajet['destination']; ?></td>

            <td><?= $trajet['type_transport']; ?></td>

            <td><?= $trajet['statut']; ?></td>

            <td>
                <a href="index.php?page=trajets&delete=<?= $trajet['id']; ?>">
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