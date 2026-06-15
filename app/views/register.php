<?php require_once __DIR__ . '/layout.php'; ?>

<div class="container">

    <h1>Inscription</h1>

    <?php if (!empty($error)): ?>
        <div class="error-message">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="index.php?page=register" method="POST">

        <input
            type="text"
            name="nom"
            placeholder="Nom"
            required
        >

        <input
            type="text"
            name="prenom"
            placeholder="Prénom"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Email"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Mot de passe"
            required
        >

        <select name="role" required>
            <option value="">Choisir un rôle</option>
            <option value="client">Client</option>
            <option value="chauffeur">Chauffeur</option>
        </select>

        <button type="submit">S'inscrire</button>

    </form>

    <p>
        Déjà un compte ?
        <a href="index.php?page=login">Se connecter</a>
    </p>

</div>

</main>
</body>
</html>