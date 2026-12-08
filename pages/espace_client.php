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

    if (isset($_POST["deconnexion"])){
        unset($_SESSION["client"]);
        $_SESSION["message"] = "Vous êtes déconnecté";

        header("Location: espace_client.php");
        exit;
    }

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
                    "prenom" => $client["prenom"],
                    "pseudo" => $client["pseudo"],
                    "role" => $client["role"]
                ];

                header("Location: espace_client.php");
                exit;
            }
        }
    }

    include __DIR__ . "/../includes/header.php";
?>
    <main>
        <h1>Espace client</h1>
        <?php

            if (isset($_SESSION["client"])) {
                require __DIR__ . "/../includes/espace_client_connected.php";
            } else {
                require __DIR__ . "/../includes/espace_client_notconnected.php";
            }
        ?>
    </main>
    <?php

        include __DIR__ . "/../includes/footer.php";
    ?>