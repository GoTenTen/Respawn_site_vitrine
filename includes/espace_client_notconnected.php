<?php if ($message_flash !== "") {?>
        <p class="message_succes"><?= htmlspecialchars($message_flash); ?></p><?php } ?>
        <section>
            <form method="post">
                <fieldset>
                    <legend>Connexion</legend>
                    <?php if ($erreur !== "") {?>
                    <p class="erreur"><?= htmlspecialchars($erreur); ?></p><?php } ?>
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email">

                    <label for="mdp">Mot de passe</label>
                    <input type="password" id="mdp" name="mdp">

                    <button type="submit">Se connecter</button>
                </fieldset>

                <p><a href="#">Mot de passe oublié ?</a></p>
                <p>Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
            </form>
        </section>