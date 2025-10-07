<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lucas Laulanet</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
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
<?php
  if(isset($_POST['envoie'])){
    $nom = $_POST['nom'];
    $email = "From: ".$_POST['email'];
    $objet = $_POST['objet'];
    $message = $_POST['message'];
    $destinataire = "lucas.laulanet08@gmail.com";

    mail($destinataire, $objet, $message, $email);
  }
?>
<body class="bg-pastel dark:bg-fonce text-fonce dark:text-pastel font-sans">

  <!-- HEADER -->
  <header class="bg-fonce text-white p-4 sticky top-0 shadow-md z-50">
    <div class="container mx-auto flex justify-between items-center">
      <h1 class="text-2xl font-bold"> Mon Portfolio</h1>
      <div class="md:hidden">
        <button id="menu-btn">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
            viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
            d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
      </div>
      <nav id="menu" class="hidden md:flex space-x-4 text-lg">
        <a href="#" class="hover:underline">Présentation</a>
        <a href="pages/projets.php" class="hover:underline">Projets</a>
        <a href="#parcours" class="hover:underline">Parcours</a>
        <a href="#competences" class="hover:underline">Compétences</a>
        <a href="pages/entreprise.php" class="hover:underline">Entreprise</a>
        <a href="pages/veille.php" class="hover:underline">Veille TECH</a>
        <a href="#contact" class="hover:underline">Contact</a>
        <button id="theme-toggle" class="ml-4">🌗</button>
      </nav>
    </div>
    <div id="mobile-menu" class="md:hidden hidden flex-col space-y-2 mt-2 text-center bg-corail text-white">
      <a href="#" class="block py-1">Présentation</a>
      <a href="pages/projets.php" class="block py-1">Projets</a>
      <a href="#parcours" class="block py-1">Parcours</a>
      <a href="#competences" class="block py-1">Compétences</a>
      <a href="pages/entreprise.php" class="block py-1">Entreprise</a>
      <a href="pages/veille.php" class="block py-1">Veille TECH</a>
      <a href="#contact" class="block py-1">Contact</a>
    </div>
  </header>

  <!-- PRÉSENTATION -->
  <section id="presentation" class="max-w-3xl mx-auto py-12 px-4">
    <h2 class="text-3xl dark:text-pastel font-bold text-fonce mb-4">Présentation</h2>
    <p class="text-lg">Bonjour, je m'appelle <a target="_blank" href="pages/CV.pdf"><strong class="dark:text-corail">Lucas Laulanet</strong></a></p> 
    <p class="text-lg">Je suis un passionné de l'informatique et du développement web et voici mon portfolio.</p>
    <br>
    <p class="text-lg">Après un Bac Général, je suis actuellement en deuxième année de BTS SIO option SLAM.</p>
    <br>
    <p class="text-lg">N'hésitez pas à parcourir mon portfolio pour découvrir mes projets récents. Vous pouvez également me contacter pour toutes questions ou demandes !</p>
  </section>

  <!-- PROJETS -->
  <section id="projets" class="max-w-3xl mx-auto py-12 px-4 bg-white dark:bg-gray-700 rounded shadow-md">
    <h2 class="text-3xl font-bold text-fonce dark:text-pastel mb-4">Mes Projets</h2>
    <ul class="space-y-3 text-lg">
      <li><a href="pages/projets/annexe8_1.pdf" target="_blank"><strong class="text-corail"> Annexe 8.1 </strong></a></li>
      <li><a target="_blank" href="#" ><strong class="text-corail"> Projet A :</strong> Portfolio</a></li>
      <li><a target="_blank" href="pages/projets/AP1/index.php" ><strong class="text-corail"> Projet B :</strong> JournaStage (journal de compte-rendu)</a><br> 
      <a class="text-sm mt-2" target="_blank" href="pages/projets/cahier_ap1.pdf">Voir le cahier des charges →</a></li>
      <li><a target="_blank" href="pages/projets/projetC.php" ><strong class="text-corail"> Projet C :</strong> Jeu Loup-Garou (java)</a></li>
      <li class="text-corail text-sm mt-2"><a href="pages/projets.php"> Plus de projets →</a></li>
    </ul>
  </section>

  <!-- PARCOURS -->
  <section id="parcours" class="max-w-3xl mx-auto py-12 px-4">
    <br>
    <h2 class="text-3xl font-bold text-fonce dark:text-pastel mb-4">Mon Parcours</h2>
    <p class="text-lg">Mon parcours a débuté avec un baccalauréat général, option Mathématiques et Numérique & Sciences Informatiques (NSI), qui m'a permis d'acquérir des bases solides en algorithmique, développement et résolution de problématiques complexes.

Actuellement en deuxième année de BTS Services Informatiques aux Organisations (SIO) avec une spécialisation en Solutions Logicielles et Applications Métier (SLAM), je développe mes compétences en programmation et en conception de logiciels.</p>
  </section>

  <!-- COMPÉTENCES -->
  <section id="competences" class="max-w-3xl mx-auto py-12 px-4 bg-white dark:bg-gray-700 rounded shadow-md">
    <br>
    <h2 class="text-3xl font-bold text-fonce dark:text-pastel mb-4">Compétences</h2>
    <br>
    <ul class="grid grid-cols-2 gap-4 text-lg list-disc pl-5 dark:text-corail">
      <li>🌐 HTML</li>
      <li>☕ JAVA</li>
      <li>🎨 CSS</li>
      <li>🐍 Python</li>
      <li>🛢️ MySQL</li>
      <li>🐘 PHP</li>
    </ul>
  </section>

  <!-- CONTACT -->
  <section id="contact" class="max-w-3xl mx-auto py-12 px-4">
    <h2 class="text-3xl font-bold text-fonce dark:text-pastel mb-4">Contact</h2>
    <form method="post" action="#" class="bg-white dark:bg-gray-700 p-6 rounded shadow space-y-4">
      <div>
        <label for="nom" class="block font-medium dark:text-corail">Nom :</label>
        <input type="text" id="nom" name="nom" class="w-full border p-2 rounded dark:bg-gray-600" required>
      </div>
      <div>
        <label for="email" class="block font-medium dark:text-corail">Email :</label>
        <input type="email" id="email" name="email" class="w-full border p-2 rounded dark:bg-gray-600" required>
      </div>
      <div>
        <label for="objet" class="block font-medium dark:text-corail">Objet :</label>
        <input type="text" id="objet" name="objet" class="w-full border p-2 rounded dark:bg-gray-600" required>
      </div>
      <div>
        <label for="message" class="block font-medium dark:text-corail">Message :</label>
        <textarea id="message" name="message" rows="5"  class="w-full border p-2 rounded dark:bg-gray-600 " required></textarea>
      </div>
      <button type="submit" name="envoie" class="bg-corail dark:bg-fonce text-white dark:text-corail px-4 py-2 rounded hover:bg-[#e98275]">Envoyer</button>
    </form>
    <div class="mt-6 text-sm">
      <p><strong>Email :</strong> lucas.laulanet08@gmail.com</p>
      <p><strong>Téléphone :</strong> 07 69 95 54 24</p>
      <p><strong>LinkedIn :</strong> <a href="https://www.linkedin.com/in/lucas-laulanet-0a8a562a2/" target="_blank" class="text-fonce underline">Voir mon profil</a></p>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="bg-fonce text-pastel text-center py-4 mt-12">
    <p>&copy; 2025 - Lucas Laulanet | Tous droits réservés</p>
  </footer>

  <!-- JS -->
  <script>
    const menuBtn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');
    const themeToggle = document.getElementById('theme-toggle');
    const htmlEl = document.documentElement;

    menuBtn.addEventListener('click', () => {
      menu.classList.toggle('hidden');
    });

    themeToggle.addEventListener('click', () => {
      htmlEl.classList.toggle('dark');
    });
  </script>

</body>
</html>
