<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Loup-garou</title>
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
    <h1 class="text-3xl font-bold">Loup-garou</h1>
    <p class="mt-2">Voici le projet de Loup-garou en Java.</p>
  </header>
</a>
<body>
<br>
  <div  class="max-w-3xl mx-auto py-12 px-4 bg-white rounded shadow-md">
    <h1 class="text-3xl font-bold text-fonce mb-4">🎮 Loup-garou</h1>
    <h2>📝 Description</h2>
    <p>
      Le but des villageois est de démasquer et d'éliminer les loups-garous, tandis que celui des loups-garous est de ne pas se faire démasquer et d'exterminer les villageois
    </p>
    <br>
    <h2>⚙️ Fonctionnalités</h2>
    <ul>
      <li>Interface graphique interactive (Windows builder)</li>
      <li>Choix du nombre de joueurs</li>
    </ul>
    <br>
    <h2>📸 Captures d’écran</h2>
    <img src="img/LG2.png" alt="Capture d'écran du jeu"><br>
    <img src="img/LG3.png" alt="Deuxième capture d'écran du jeu"><br>
    <img src="img/LG1.png" alt="Troisième capture d'écran du jeu">
    <br>
    <h2>🔗 Code Source</h2>
    <p>
      <a target="_blank" href="https://github.com/LucasL777/Loup-garou.git" class="button" target="_blank">Voir sur GitHub →</a>
    </p>
    <br>
    <h2>🎯 Ce que j’ai appris</h2>
    <p>
      Ce projet m’a permis de consolider mes compétences en programmation orientée objet et d'expérimenter la conception d'une interface utilisateur.
    </p>
  </div>
</body>
</html>
