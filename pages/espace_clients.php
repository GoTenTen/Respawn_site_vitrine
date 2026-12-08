<?php
    session_start();

    $message_flash = "";
    if (isset($_SESSION["message"])){
        $message_flash = $_SESSION["message"];
        unset($_SESSION["message"]);
    }

    require_once __DIR__ . '/../config/connexion.php';

    $title = "Espace clients - Respawn";

    $css = ["formulaires.css"];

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
        else{
            $req = $pdo -> prepare("SELECT id_client, prenom, pseudo, `role`,  mot_de_passe FROM client WHERE email = :email");
            $req -> execute([":email" => $email]);
            $client = $req -> fetch();

            if (($client === False) || (!(password_verify($mdp, $client["mot_de_passe"])))){
                $erreur = "Email ou mot de passe incorrect";
            }
            else{
                $_SESSION["client"] = [
                    "id_client" => $client["id_client"],
                    "prenom"    => $client["prenom"],
                    "pseudo"    => $client["pseudo"],
                    "role"      => $client["role"]
                ];

                header("Location: espace_clients.php");
                exit;
            }
        }
    }

    include "../includes/header.php";
?>
    <main>
        <h1>Espace client</h1>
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
    </main>
    <?php

        include "../includes/footer.php";
    ?>