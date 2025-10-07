<html>
<head>
	<title>Accueil</title>
</head>
<body style="text-align: center; margin-top: 100px; font-size: 30px;">

<?php
$name=$_POST['name'];
htmlspecialchars($name);

$email=$_POST['email'];
htmlspecialchars($email);

$genre=$_POST['genre'];
htmlspecialchars($genre);

$poste=$_POST['menu'];
htmlspecialchars($poste);

$comm=$_POST['comm'];
htmlspecialchars($comm);

$ident=$_POST['ident'];
htmlspecialchars($ident);

$mdp=$_POST['pass'];
htmlspecialchars($mdp);

echo"Bonjour ".$genre." ".$name."<br>";
if($poste==1){
	echo"coût d'inscription: 50€<br>";
}elseif($poste==2){
	echo"coût d'inscription: 10€<br>";
}elseif($poste==4){
	echo"coût d'inscription: gratuit<br>";
}elseif($poste==3){
	echo"coût d'inscription: 20€<br>";
} 
?>
<FORM method="post" action="confirmer.php">
<input type="hidden" name="ident" value="<?= htmlspecialchars($ident); ?>">
<input type="hidden" name="comm" value="<?= htmlspecialchars($comm); ?>">
<input type="hidden" name="name" value="<?= htmlspecialchars($name); ?>">
<input type="hidden" name="email" value="<?= htmlspecialchars($email); ?>">
<input type="hidden" name="poste" value="<?= htmlspecialchars($poste); ?>">
<input type="hidden" name="genre" value="<?= htmlspecialchars($genre); ?>">
<input type="hidden" name="mdp" value="<?= htmlspecialchars($mdp); ?>">
<input type="submit" value="Confirmer">
</form>
</body>
</html>

	

