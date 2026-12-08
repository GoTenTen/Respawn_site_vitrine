<?php
    session_start();

    require_once __DIR__ . '/../config/connexion.php';

    $title = "Inscription - Respawn";

    $css = ["formulaires.css"];

    $erreurs = [];
    $saisies = ["nom" => "", "prenom" => "", "email" => "", "telephone" => "", "pseudo" => "", "date_naissance" => ""];

    if ($_SERVER["REQUEST_METHOD"] === "POST"){
        foreach ($saisies as $nom_champ => $valeur_initiale){
            $saisies[$nom_champ] = trim($_POST[$nom_champ] ?? "");
        }
        $mdp = $_POST["mdp"] ?? "";
        $confirmation = $_POST["confirmation"] ?? "";

        if ($saisies["nom"] === "" || $saisies["prenom"] === ""){
            $erreurs[] = "Le nom et le prénom sont obligatoires.";
        }
        if (!filter_var($saisies["email"], FILTER_VALIDATE_EMAIL)){
            $erreurs[] = "Email invalide.";
        }
        if (mb_strlen($mdp) < 8){
            $erreurs[] = "Le mot de passe doit faire au moins 8 caractères.";
        }
        if ($mdp !== $confirmation){
            $erreurs[] = "Les mots de passe ne correspondent pas.";
        }

        if (empty($erreurs)){
            $req = $pdo->prepare("SELECT email, pseudo FROM client WHERE email = :email OR (pseudo = :pseudo AND pseudo IS NOT NULL)");
            $req->execute(["email" => $saisies["email"], "pseudo" => $saisies["pseudo"]]);
            foreach ($req->fetchAll() as $doublon){
                if ($doublon["email"] === $saisies["email"]){
                    $erreurs[] = "Cet email est déjà utilisé.";
                }
                if ($saisies["pseudo"] !== "" && $doublon["pseudo"] === $saisies["pseudo"]){
                    $erreurs[] = "Ce pseudo est déjà pris.";
                }
            }
        }

        if (empty($erreurs)){
            $req = $pdo->prepare("INSERT INTO client (nom, prenom, email, mot_de_passe, telephone, pseudo, date_naissance) VALUES (:nom, :prenom, :email, :mot_de_passe, :telephone, :pseudo, :date_naissance)");
            $req->execute([
                "nom" => $saisies["nom"],
                "prenom" => $saisies["prenom"],
                "email" => $saisies["email"],
                "mot_de_passe" => password_hash($mdp, PASSWORD_DEFAULT),
                "telephone" => $saisies["telephone"] !== "" ? $saisies["telephone"] : null,
                "pseudo" => $saisies["pseudo"] !== "" ? $saisies["pseudo"] : null,
                "date_naissance" => $saisies["date_naissance"] !== "" ? $saisies["date_naissance"] : null,
            ]);

            $_SESSION["message"] = "Compte créé, tu peux te connecter.";
            header("Location: espace_clients.php");
            exit;
        }
    }

    include "../includes/header.php";
?>
    <main>
        <h1>Inscription</h1>
        <section>
            <form method="post">
                <fieldset>
                    <legend>Créer un compte</legend>
                    <?php foreach ($erreurs as $erreur) { ?>
                    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
                    <?php } ?>

                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" maxlength="50" required value="<?= htmlspecialchars($saisies["nom"]) ?>">

                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" maxlength="50" required value="<?= htmlspecialchars($saisies["prenom"]) ?>">

                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" maxlength="100" required value="<?= htmlspecialchars($saisies["email"]) ?>">

                    <label for="mdp">Mot de passe (8 caractères min.)</label>
                    <input type="password" id="mdp" name="mdp" minlength="8" required>

                    <label for="confirmation">Confirmer le mot de passe</label>
                    <input type="password" id="confirmation" name="confirmation" minlength="8" required>

                    <label for="telephone">Téléphone (facultatif)</label>
                    <input type="tel" id="telephone" name="telephone" maxlength="20" value="<?= htmlspecialchars($saisies["telephone"]) ?>">

                    <label for="pseudo">Pseudo (facultatif)</label>
                    <input type="text" id="pseudo" name="pseudo" maxlength="50" value="<?= htmlspecialchars($saisies["pseudo"]) ?>">

                    <label for="date_naissance">Date de naissance (facultatif)</label>
                    <input type="date" id="date_naissance" name="date_naissance" value="<?= htmlspecialchars($saisies["date_naissance"]) ?>">

                    <button type="submit">Créer mon compte</button>
                </fieldset>

                <p>Déjà un compte ? <a href="espace_clients.php">Se connecter</a></p>
            </form>
        </section>
    </main>
    <?php

        include "../includes/footer.php";
    ?>
