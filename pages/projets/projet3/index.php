<html>
<head>
	<title> LOGIN </title>
	<style>
		body{
			display: flex;
            justify-content: center;
            align-items: center;
			padding: 70px;
			margin: auto;
			border: 2px solid black;
			width: 200px;
			font-size: 20px;
		}
	</style>
</head>
<body style="margin-top: 17px;">
<FORM method="post" action="accueil.php">
login:<input name="ident">
<br><br>
password:<input type="password" name="pass">
<br><br>
<input type="radio" name="genre" value="Monsieur" checked> Monsieur
<input type="radio" name="genre" value="Madame"> Madame
<br>
<br>
	<select name="menu" >
	<option value=1> Cadre
	<option value=2> Ouvrier
	<option value=3> Etudiant
	<option value=4> Sans-emploi
	</select>
<br>
<br>
description <br><textarea name="comm" rows=10 cols=40></textarea>
<br>
<br>
nom <input name="name">
<br>
<br>
email <input name="email">
<br>
<br>
<input type="submit" value="ok">
</form>
</body>

