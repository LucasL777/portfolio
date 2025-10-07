<html>
<head>
	<title>Inscription réussie</title>
</head>
<?php

include "_conf2.php";

$login=$_POST['login'];
$password=$_POST['password'];
$repeatpassword=$_POST['repeat-password'];
$nom=$_POST['nom'];
$prenom=$_POST['prenom'];
$email=$_POST['email'];
$tel=$_POST['tel'];
$datenaissance=$_POST['date-naissance'];
$sexe=$_POST['sexe'];
if ($sexe=='homme'){
	$genre='0';
	}
else{
	$genre='1';
}

$datebac=$_POST['bac-annee'];


if ($repeatpassword != $password) {
	echo "probleme";
}
else {
	if($connexion = mysqli_connect($serveur, $user, $mdp, $nomBDD))
	{
		$requete = "Insert into adherent_td4 (nom, prenom, email, login, password, dateNaissance, Sexe, Annee_BAC, tel) VALUE ('$nom','$prenom','$email','$login','$password','$datenaissance','$genre','$datebac','$tel')";
		if (!mysqli_query($connexion,$requete)) 
		{
			echo "<br>Erreur : ".mysqli_error($connexion)."<br>";
		}
		$requete2 = "Select nb from clef_td4 where id=1";
		$resultat=mysqli_query($connexion, $requete2);
		while($donnees = mysqli_fetch_assoc($resultat)){
			$var1 = $donnees['nb'];
		}
	}
	else
	{
		echo 'Erreur';
}
}
?>
<body>
	<a href="index.php">Retour à la page de connexion</a>
	<p>Voici la clé pour vous connecter:<?php echo $var1; ?></p>
</body>
</html>