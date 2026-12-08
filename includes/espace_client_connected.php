<section>
    <h2 class="espace_client_nom">Bonjour, <?= htmlspecialchars($_SESSION["client"]["prenom"]) ?> !</h2>

    <?php if (!empty($_SESSION["client"]["pseudo"])) { ?>
        <p>Pseudo : <?= htmlspecialchars($_SESSION["client"]["pseudo"]) ?></p>
    <?php } ?>
    <!-- Rajouter du contenu dans cette page à l'avenir -->
    <form method="post">
        <button type="submit" name="deconnexion">Se déconnecter</button>
    </form>
</section>