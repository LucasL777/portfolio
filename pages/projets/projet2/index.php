<html>
<head>
	<meta charset="utf-8">
	<title>Accueil</title>
	<link rel="stylesheet" href="css.css"> 
</head>
<body>
	<header><h1 align ="center">Bienvenue sur ma page</h1></header>
	<hr>
	<p> Je suis Lucas Laulanet. Je suis actuellement en 1ère année de BTS SIO SLAM</p>
	<table align= "center", border=1> 
			<tr> 
				<th colspan =2>
					<font size = 8> 
						<b> 
							<u> Contactez moi </u> 
						</b> 
					</font> 
				</th>
			</tr> 
			<tr> 
				<td> Tel </td> 
				<td> 07.69.95.54.24 </td> 
			</tr>
			<tr> 
				<td> email </td> 
				<td> lucas.laulanet08@gmail.com </td> 
			</tr>
	</table>
	<br>
	<hr>
	<p align="center"> Vous pouvez également me contacter en complétant ce formulaire :</p>
	<FORM method="post" action="reception_mail.php">
	<p align="center">
		Votre email : <input name="email"><br><br>
		Votre nom : <input name="nom"><br><br>
		<input type="radio" name="genre" value="Monsieur" checked> Monsieur
		<input type="radio" name="genre" value="Madame"> Madame<br><br>
		<input type="radio" name="urgence" value="URGENT" checked> Urgent
		<input type="radio" name="urgence" value="IMPORTANT"> Important<br><br>
		Objet de votre email : <input name="objet"><br><br>
		Votre message : <br><textarea name="text" rows = 10 cols = 40></textarea><br><br>
		<input type="submit" value="Envoie">
	</p>
	</form>
	<hr>
</body>
</html>
