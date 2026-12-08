<?php
    session_start();

    require_once __DIR__ . '/../config/connexion.php';

    $title = "Espace clients - Respawn";

    $css = ["formulaires.css"];

    $comptetest = [
        "email" => "test@respawn.fr",
        "mdp" => "testTest123"
    ];

    $erreur = "";
    if ($_SERVER["REQUEST_METHOD"] === "POST"){
        $email = trim($_POST["email"] ?? "");
        $mdp = $_POST["mdp"] ?? "";
        if ($email === ""){
            $erreur = "Email vide.";
        }
        elseif ($mdp === ""){
            $erreur = "Mot de passe vide.";
        }
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $erreur = "Email invalide.";
        }
        elseif (($email !== $comptetest["email"]) || ($mdp !== $comptetest["mdp"])){
            $erreur = "Email ou mot de passe incorrect.";
        }
    }

    include "../includes/header.php";
?>
    <main>
        <h1>Espace client</h1>
        <section>
            <form method="post">
                <fieldset>
                    <legend>Connexion</legend>
                    <?php if ($erreur !== "") {?>
                    <p class="erreur"><?= $erreur ?></p>
                    <?php } ?>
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
    </main>
    <?php

        include "../includes/footer.php";
    ?>