<?php require_once 'layout.php'; ?>

<div class="container">

    <h1>Gestion des véhicules</h1>

    <form method="POST" action="index.php?page=vehicules">

        <input
            type="text"
            name="immatriculation"
            placeholder="Immatriculation"
            required
        >

        <select name="type" required>

            <option value="bus">Bus</option>
            <option value="camion">Camion</option>
            <option value="voiture">Voiture</option>
            <option value="navette">Navette</option>

        </select>

        <input
            type="number"
            name="capacite"
            placeholder="Capacité"
            required
        >

        <select name="etat" required>

            <option value="disponible">Disponible</option>
            <option value="maintenance">Maintenance</option>
            <option value="occupe">Occupé</option>

        </select>

        <button type="submit">
            Ajouter un véhicule
        </button>

    </form>

    <hr>

    <h2>Liste des véhicules</h2>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Immatriculation</th>
            <th>Type</th>
            <th>Capacité</th>
            <th>État</th>
            <th>Action</th>
        </tr>

        <?php foreach($vehicules as $vehicule): ?>

        <tr>

            <td><?= $vehicule['id']; ?></td>

            <td><?= $vehicule['immatriculation']; ?></td>

            <td><?= $vehicule['type']; ?></td>

            <td><?= $vehicule['capacite']; ?></td>

            <td><?= $vehicule['etat']; ?></td>

            <td>
                <a href="index.php?page=vehicules&delete=<?= $vehicule['id']; ?>">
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