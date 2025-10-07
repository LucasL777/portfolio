<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stackfinder</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Stackfinder</h1>
        <FORM method="post" action="index2.php">
            <div class="input-group">
                <label for="login">Login :</label>
                <input type="text" id="login" name="login" placeholder="Votre login" required>
            </div>
            <div class="input-group">
                <label for="password">Password :</label>
                <input type="password" id="password" name="password" placeholder="Votre mot de passe" required>
            </div>
			<div class="input-group">
                <label for="clef">Clé d'accès :</label>
                <input type="password" id="clef" name="clef" placeholder="Clé d'accès" required>
            </div>
            <button type="submit" class="button">Connecter</button>
        </form>
        <a href="inscription.html" class="link">Créer un nouveau compte</a>
    </div>
</body>
</html>