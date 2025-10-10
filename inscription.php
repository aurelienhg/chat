<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion au chat</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body>
    <?php 
        if(isset($_POST['button_inscription'])){
            //si le formulaire est envoyé
            //se connecter à la base de donnée
            include "connexion_bdd.php";
            //extraire les infos du formulaire
            extract($_POST);
            //verif si les champs sont vides
            if(isset($email) && $email != "" && isset($mdp1) && $mdp1 != "" && isset($mdp2) && $mdp2 != ""){
                //vérifions si les mots de passes dont conforme
                if($mdp1 != $mdp2){
                    $error = "Mots de passes différents";
                }else {
                    //si non verifier que le mail existe
                    $req = mysqli_query($con , "SELECT * FROM utilisateurs WHERE email = '$email'");
                    if(mysqli_num_rows($req) == 0){
                        //si il n'existe pas
                        $n = mt_rand();
                        $req = mysqli_query($con , "INSERT INTO utilisateurs VALUES ($n, '$email', ' $mdp1')");
                        if($req){
                            // si compte créé
                            $_SESSION['message'] = "Compte créé avec succès";
                            header("location:index.php");
                        }else{
                            $error = "Inscription KO";
                        }
                    }else{
                        //si il existe
                        $error = "Cet Email existe déjà";
        
                    }
                }
            }else {
                 //si les champs sont vides
                $error = "Veuillez remplir tous les champs !" ;    
            }
        }
    ?>
 <form action="" method="POST" class="form_connexion_inscription">
    <h1>INSCRIPTION</h1>
    <p class="message_error">
         <?php
           //afficher le message qui dit qu'un compte a été créer
           if(isset($error)){
               echo $error ;
           }
        ?>
    </p>
    <label>Adresse Mail</label>
    <input type="email" name="email">
    <label>Mots de passe</label>
    <input type="password" name="mdp1" class="mdp1">
    <label>Confirmation du mots de passe</label>
    <input type="password" name="mdp2" class="mdp2">
    <input type="submit" value="inscription" name="button_inscription">
    <p class="link">Vous avez un compte ? <a href="index.php">Se connecter</a></p>
 </form>
 <script src="script.js"></script>
</body>
</html>