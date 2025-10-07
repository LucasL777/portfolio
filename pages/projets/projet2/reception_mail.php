<?php
$email = $_POST['email'];
$nom = $_POST['nom'];
$genre = $_POST['genre'];
$urgence = $_POST['urgence'];
$objet = $_POST['objet'];
$text = $_POST['text'];
$destinataire = "lucas.laulanet08@gmail.com";

if (mail($destinataire, $objet, $text, $email)) {
    echo "Email envoyé avec succès.";
} else {
    echo "Échec de l'envoi de l'email.";
}
?>