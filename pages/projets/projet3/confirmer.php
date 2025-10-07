<html>
<head>
	<title>Inscription</title>
</head>
<body style="text-align: center; margin-top: 100px; font-size: 20px;">
<p style="font-size: 30px;">Inscription validée</p>

<?php
$ident=$_POST['ident'];
$name=$_POST['name'];
$genre=$_POST['genre'];
$poste=$_POST['poste'];
$email=$_POST['email'];
$comm=$_POST['comm'];
$mdp=$_POST['mdp'];

echo"identifiant:".$ident."<br>";
echo"mdp:".$mdp."<br>";
echo"nom:".$name."<br>";
echo"email:".$email."<br>";
echo"genre:".$genre."<br>";
if($poste==1){
	echo"poste: Cadre";
}elseif($poste==2){
	echo"poste: Ouvrier";
}elseif($poste==4){
	echo"poste: Sans-emploie";
}elseif($poste==3){
	echo"poste: Etudiant";
} 
echo"<br>";
echo"description:".$comm;
?>
</body>
</html>