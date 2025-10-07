<html>
<head>
	<title> Mes informations </title>
	<style>
    table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
      font-size: 18px;
      text-align: center;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 8px;
    }
    th {
      background-color: #f4f4f4;
      font-weight: bold;
	  width: 25%;
    }
    tr:nth-child(even) {
      background-color: #f9f9f9;
    }
    tr:hover {
      background-color: #f1f1f1;
    }
	p {
		text-align: center;
		font-size: 20px;
		font-weight: bold;
	}
	a {
		font-size: 20px;
		text-decoration: none;
		color: black;
		align: center;
	}
  </style>
</head>
<body>
<?php
include "_conf2.php";
$login=$_POST['login'];
$password=$_POST['password'];
$clef=$_POST['clef'];
$retour="login: ".$login."   mdp: ".$password;
$var1 = null;
$var2 = null;
$var3 = null;
$var4 = null;
$var5 = null;
$var6 = null;
$var7 = null;
$var8 = null;
$var10 = null;
$var9 = "Vos informations";

if($connexion = mysqli_connect($serveur, $user, $mdp, $nomBDD))
	{
		$requete = "Select adherent_td4.* from adherent_td4, clef_td4 where login = '$login' and password = '$password' and clef_td4.nb = '$clef'";
		$resultat=mysqli_query($connexion, $requete);
		while($donnees = mysqli_fetch_assoc($resultat)){
		$var1 = $donnees['nom'];
		$var2 = $donnees['prenom'];
		$var3 = $donnees['email'];
		$var4 = $donnees['login'];
		$var5 = $donnees['password'];
		$var6 = $donnees['dateNaissance'];
		$var7 = $donnees['Sexe'];
		$var8 = $donnees['Annee_BAC'];
		$var10 = $donnees['tel'];
		if($var10==""){
				$var10='Non renseigné';
		}
		if($var7=='0'){
			$var7='Homme';
		}
		if($var7=='1'){
			$var7='Femme';
		}
		$retour= "";
		}
			
	}
	else{
		echo 'Erreur';
	}
if($retour==""):
?>
<h1 align=center><?php echo $var9; ?><h1>
	<table>
		<tr>
			<th>Nom:</th><td><?php echo $var1; ?></td>
		</tr>
		<tr>
			<th>Prénom:</th><td> <?php echo $var2; ?></td>
		</tr>
		<tr>
			<th>Email:</th><td> <?php echo $var3; ?></td>
		</tr>
		<tr>
			<th>Tel:</th><td> <?php echo $var10; ?></td>
		</tr>
		<tr>
			<th>Login:</th><td> <?php echo $var4; ?></td>
		</tr>
		<tr>
			<th>Password:</th><td> <?php echo $var5; ?></td>
		</tr>
		<tr>
			<th>Date de naissance:</th><td> <?php echo $var6; ?></td>
		</tr>
		<tr>
			<th>Sexe:</th><td> <?php echo $var7; ?></td>
		</tr>
		<tr>
			<th>Année du BAC:</th><td> <?php echo $var8; ?></td>
		</tr>
	</table>
	<br>
	<div style="text-align: center;">
	<a href="index.php"> Se déconnecter </a>
	</div>
</body>
</html>
<?php
else:
	?><h1 align=center>Vous n'avez pas de compte avec les informations suivantes ou la clé de connexion n'est pas correcte:</h1>
	<p>login : <?php echo $login ?></p>
	<p>password : <?php echo $password ?></p>
	<br>
	<div style="text-align: center;">
	<a href="index.php">retour</a>
	</div>
<?php
endif;
?>