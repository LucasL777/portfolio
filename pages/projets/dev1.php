<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mini-jeux</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            pastel: '#AED6DC',
            corail: '#FF9A8D',
            fonce: '#4A536B'
          }
        }
      }
    }
  </script>
</head>
<body class="bg-pastel text-fonce font-sans min-h-screen flex flex-col">
<a href="../../index.php" onclick="window.close(); return false;">
  <header class="bg-fonce text-white p-6 text-center shadow-md">
    <h1 class="text-3xl font-bold">Mini-jeux</h1>
    <p class="mt-2">Voici un projet de mini-jeux en Java.</p>
  </header>
</a>
<body>
<br>
  <div  class="max-w-3xl mx-auto py-12 px-4 bg-white rounded shadow-md">
    <h1 class="text-3xl font-bold text-fonce mb-4">🎮 Shifumi / Devine le nombre / Calculs mathématiques</h1>
    <h2>📝 Description</h2>
    <p>
        Le programme nous permet de choisir entre plusieurs mini-jeux : Shifumi, Devine le nombre, calcul de factorielle et de table de multiplication. A la fin d'une partie, il est possible de commencer une nouvelle partie de ce mêm jeux ou d'un autre.
    </p>
    <br>
    <h2>⚙️ Fonctionnalités</h2>
    <ul>
      <li>Interface en ligne de commande</li>
      <li>Possibilité de jouer indéfiniment</li>
    </ul>
    <br>
    <h2>📸 Captures d’écran</h2>
    <img src="img/dev1.png" alt="Capture d'écran du jeu"><br>
    <br>
    <h2>🔗 Code Source</h2>
    <p>
      <a target="_blank" href="https://github.com/LucasL777/Mini-jeux.git" class="button" target="_blank">Voir sur GitHub →</a>
    </p>
    <br>
    <h2>🎯 Ce que j’ai appris</h2>
    <p>
      Ce projet m’a permis de me familiariser avec la programmation en java ainsi que d'apprendre les bases des fonctions et des procédures.
    </p>
  </div>
</body>
</html>
