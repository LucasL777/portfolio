<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mes Projets</title>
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
<a href="../index.php">
  <header class="bg-fonce text-white p-6 text-center shadow-md">
    <h1 class="text-3xl font-bold">Mes projets</h1>
    <p class="mt-2">Explore mes projets informatiques !!!</p>
  </header>
</a>
  <div class="flex-grow">
  <main class="max-w-7xl mx-auto px-4 py-10">
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

    <!-- Projet 9 -->
    <div class="bg-white rounded-lg shadow hover:shadow-xl transition p-4">
        <a href="projets/projetC.php" class=" text-sm mt-2 inline-block" target="_blank">
        <img src="projets/img/LG1.png" alt="projet C" class="rounded-md mb-4">
        <br><br>
        <h2 class="text-xl font-semibold text-corail">Java</h2>
        <p class="text-sm mt-2">Jeu du loup-garou</p>
        Voir plus →
        </a>
      </div>

    <!-- Projet 8 -->
    <div class="bg-white rounded-lg shadow hover:shadow-xl transition p-4">
        <a href="projets/AP1/index.php" class=" text-sm mt-2 inline-block" target="_blank">
        <img src="projets/img/ap1.png" alt="AP1" class="rounded-md mb-4">
        <br><br>
        <h2 class="text-xl font-semibold text-corail">AP1</h2>
        <p class="text-sm mt-2">Journal de compte-rendu</p>
        Voir plus →
        </a>
      </div>
    
    <!-- Projet 7 -->
    <div class="bg-white rounded-lg shadow hover:shadow-xl transition p-4">
        <a href="projets/dev1.php" class=" text-sm mt-2 inline-block" target="_blank">
        <img src="projets/img/java.png" alt="Mini-jeux java" class="rounded-md mb-4">
        <br><br>
        <h2 class="text-xl font-semibold text-corail">JAVA</h2>
        <p class="text-sm mt-2">Mini-jeux java (procédures et fonctions)</p>
        Voir plus →
        </a>
      </div>

    <!-- Projet 6 -->
    <div class="bg-white rounded-lg shadow hover:shadow-xl transition p-4">
        <a href="projets/ticket_GLPI.pdf" class=" text-sm mt-2 inline-block" target="_blank">
        <img src="projets/img/tuto_glpi.webp" alt="GLPI" class="rounded-md mb-4">
        <br><br>
        <h2 class="text-xl font-semibold text-corail">GLPI</h2>
        <p class="text-sm mt-2">Résolution de ticket GLPI</p>
        Voir plus →
        </a>
      </div>

    <!-- Projet 5 -->
    <div class="bg-white rounded-lg shadow hover:shadow-xl transition p-4">
        <a href="projets/tuto_glpi.pdf" class=" text-sm mt-2 inline-block" target="_blank">
        <img src="projets/img/tuto_glpi.webp" alt="GLPI" class="rounded-md mb-4">
        <br><br>
        <h2 class="text-xl font-semibold text-corail">Tutoriel</h2>
        <p class="text-sm mt-2">Installation de GLPI</p>
        Voir plus →
        </a>
      </div>

    <!-- Projet 4 -->
    <div class="bg-white rounded-lg shadow hover:shadow-xl transition p-4">
        <a href="projets/projet4/index.php" class=" text-sm mt-2 inline-block" target="_blank">
        <img src="projets/img/projet4.png" alt="Projet 4" class="rounded-md mb-4">
        <h2 class="text-xl font-semibold text-corail">Projet 4</h2>
        <p class="text-sm mt-2">Formulaire avec connexion BDD</p>
        Voir plus →
        </a>
      </div>

    <!-- Projet 3 -->
    <div class="bg-white rounded-lg shadow hover:shadow-xl transition p-4">
        <a href="projets/projet3/index.php" class=" text-sm mt-2 inline-block" target="_blank">
        <img src="projets/img/projet3.png" alt="Projet 3" class="rounded-md mb-4">
        <h2 class="text-xl font-semibold text-corail">Projet 3</h2>
        <p class="text-sm mt-2">Premier formulaire HTML</p>
        Voir plus →
        </a>
      </div>
      
      <!-- Projet 2 -->
      <div class="bg-white rounded-lg shadow hover:shadow-xl transition p-4">
        <a href="projets/projet2/index.php" class=" text-sm mt-2 inline-block" target="_blank">
        <img src="projets/img/projet2.png" alt="Projet 2" class="rounded-md mb-4">
        <h2 class="text-xl font-semibold text-corail">Projet 2</h2>
        <p class="text-sm mt-2">Page HTML avec CSS et PHP</p>
        Voir plus →
        </a>
      </div>

      <!-- Projet 1 -->
      <div class="bg-white rounded-lg shadow hover:shadow-xl transition p-4">
        <a href="projets/projet1/index.html" class=" text-sm mt-2 inline-block" target="_blank">
        <img src="projets/projet1/img/doctor_guitars.jpg" alt="Projet 1" class="rounded-md mb-4">
        <h2 class="text-xl font-semibold text-corail">Projet 1</h2>
        <p class="text-sm mt-2">Voici ma première page web</p>
        Voir plus →
        </a>
      </div>


      <!-- Ajoute autant de projets que tu veux en copiant ce bloc -->

    </div>
  </main>
  </div>
  <footer class="bg-fonce text-pastel text-center py-4 mt-10">
    <p>&copy; 2025 - Lucas Laulanet | Tous droits réservés</p>
  </footer>

</body>
</html>
