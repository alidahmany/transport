<?php require_once 'layout.php'; ?>

<div class="container">

    <h1>Connexion</h1>

    <?php if(isset($error)) : ?>
        <p style="color:red;">
            <?= $error ?>
        </p>
    <?php endif; ?>

    <form action="index.php?page=login" method="POST">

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

        <button type="submit">
            Se connecter
        </button>

    </form>

    <p>
        Pas encore de compte ?
        <a href="index.php?page=register">
            S'inscrire
        </a>
    </p>

</div>

</main>
</body>
</html>