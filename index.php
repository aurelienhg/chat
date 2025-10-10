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
        if(isset($_POST['button_con'])){
            //si le formulaire est envoyé
            //se connecter à la base de donnée
            include "connexion_bdd.php";
            //extraire les infos du formulaire
            extract($_POST);
            //verif si les champs sont vides
            if(isset($email) && isset($mdp1) && $email != "" && $mdp1 != ""){
                $req = mysqli_query($con , "SELECT * FROM utilisateurs WHERE email = '$email' AND mdp = '$mdp1'");
                if(mysqli_num_rows($req) > 0){
                   //si les ids sont justes
                   //Création d'une session
                   $_SESSION['user'] = $email ;
                   //redirection vers la page chat
                   header("location:chat.php");

                }else {
                    //si non
                    $error = "Email ou Mots de passe incorrecte(s) !";
               }
            } else {
                //si les champs sont vides
                $error = "Veuillez remplir tous les champs !" ;                   
             }
        }
    ?>
 <form action="" method="POST" class="form_connexion_inscription">
    <h1>CONNEXION</h1>
    <p class="message">
         <?php
           //afficher le message qui dit qu'un compte a été créer
           if(isset($_SESSION['message'])){
               echo $_SESSION['message'] ;
               unset($_SESSION['message']);
           }
        ?>
    </p>
    <p class="message_error">
         <?php
           //afficher le message d'erreur
           if(isset($error)){
               echo $error ;
               unset($error);
           }
        ?>
    </p>
    <label>Adresse Mail</label>
    <input type="email" name="email">
    <label>Mots de passe</label>
    <input type="password" name="mdp1">
    <input type="submit" value="Connexion" name="button_con">
    <p class="link">Vous n'avez pas de compte ? <a href="inscription.php">Créer un compte</a></p>
 </form>

</body>
</html>