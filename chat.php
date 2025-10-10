<?php
    session_start();

    // je sécurise ma page en vérifiant que la variable de session "user" existe
    if(!isset($_SESSION['user'])) {
        header("location:index.php");
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>chat</title>
    <link rel="stylesheet" href="style.css" class="css">
</head>
<body>
    <div class="chat">
        <div class="button-email">
            <span><?= $_SESSION['user']; ?></span>
            <a href="deconnexion.php" class="deconnexion_btn">Déconnexion</a>

        </div>
        <div class="message_box">
            <div class="message your_message">
                <span>Vous</span>
                <p>Comment ça vas ?</p>
                <p class="date">30-09-25 16:20</p>
            </div>
            <div class="message others_message">
            <span>azerty@gmail.com</span>
            <p>Oui ca va merci</p>
            <p class="date">30-09-25 16:20</p>
            </div>
        </div>
        <form action= "" class="send_message" method="post">
            <textarea name="message" cols="30" rows="2" placeholder="Votre message"></textarea>
            <input type="submit" value="Envoyé" name="Send" >
        </form>
    </div>
    
</body>
</html>