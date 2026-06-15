<?php require_once 'layout.php'; ?>

<div class="container">

    <h1>Gestion des chauffeurs</h1>

    <form method="POST" action="index.php?page=chauffeurs">

        <input
            type="number"
            name="user_id"
            placeholder="ID utilisateur"
            required
        >

        <input
            type="text"
            name="telephone"
            placeholder="Téléphone"
            required
        >

        <input
            type="text"
            name="permis"
            placeholder="Permis"
            required
        >

        <select name="disponibilite">

            <option value="disponible">
                Disponible
            </option>

            <option value="indisponible">
                Indisponible
            </option>

        </select>

        <input
            type="text"
            name="horaires_travail"
            placeholder="Horaires de travail"
            required
        >

        <button type="submit">
            Ajouter un chauffeur
        </button>

    </form>

    <hr>

    <h2>Liste des chauffeurs</h2>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Permis</th>
            <th>Disponibilité</th>
            <th>Action</th>
        </tr>

        <?php foreach($chauffeurs as $chauffeur): ?>

        <tr>

            <td><?= $chauffeur['id']; ?></td>

            <td>
                <?= $chauffeur['nom']; ?>
                <?= $chauffeur['prenom']; ?>
            </td>

            <td><?= $chauffeur['email']; ?></td>

            <td><?= $chauffeur['telephone']; ?></td>

            <td><?= $chauffeur['permis']; ?></td>

            <td><?= $chauffeur['disponibilite']; ?></td>

            <td>
                <a href="index.php?page=chauffeurs&delete=<?= $chauffeur['id']; ?>">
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