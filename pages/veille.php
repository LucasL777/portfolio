<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Veille Technologique</title>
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
<body class="bg-pastel text-fonce font-sans min-h-screen flex flex-col">

  <!-- Header -->
<a href="../index.php">
  <header class="bg-fonce text-white p-6 text-center shadow-md">
    <h1 class="text-3xl font-bold">Ma Veille Technologique</h1>
    <p class="mt-2">Restez informés des dernières tendances sur l'informatique embarquée</p>
  </header>
</a>

  <!-- Contenu principal -->
  <main class="flex-grow max-w-5xl mx-auto p-6 space-y-12">
    <br>
    
    <!-- Introduction -->
    <section>
      <h2 class="text-2xl font-semibold text-fonce mb-4">Qu’est-ce que l'informatique embarquée ? <a target="_blank" class="text-lg" href="https://www.youtube.com/watch?v=kXCqqkkduo0"><u>Vidéo explicative</u></a></h2>
      <p class="text-lg">L'informatique embarquée est un système d'informatique intégré dans un équipement qui a pour objectif de contrôler, recueillir et fournir des informations relatives à cet équipement.</p>
    </section>

    <!-- Articles récents -->
    <section>
      <h2 class="text-2xl font-semibold text-fonce mb-4">📰 Articles & Ressources</h2>
      <ul class="space-y-4">
        <li class="bg-white rounded shadow p-4">
          <a href="https://www.cnx-software.com/2025/09/09/axelera-metis-m-2-max-edge-ai-module-doubles-llm-and-vlm-processing-speed/" class="text-corail font-bold hover:underline" target="_blank">👉 Le module Axelera Metis M.2 Max Edge AI double la vitesse de traitement LLM et VLM </a>
          <p class="text-sm mt-1">CNX SOFTWARE — Nouveaux modules de système embarqué - 9 septembre 2025</p>
        </li>
        <li class="bg-white rounded shadow p-4">
          <a href="https://www.usine-digitale.fr/article/cybersecurite-des-systemes-embarques-cadence-met-la-main-sur-la-start-up-bretonne-secure-ic.N2226109" class="text-corail font-bold hover:underline" target="_blank">👉 Cybersécurité des systèmes embarqués : Cadence met la main sur la start-up bretonne Secure-IC </a>
          <p class="text-sm mt-1">L'Usine Digitale — Renforcement de la cybersécurité chez les systèmes embarqués - 23 janvier 2025</p>
        </li> 
        <li class="bg-white rounded shadow p-4">
          <a href="https://www.journaldugeek.com/2025/01/21/gros-probleme-sur-lordinateurs-de-bord-tesla-rappelle-des-centaines-de-milliers-de-voitures/" class="text-corail font-bold hover:underline" target="_blank">👉 Gros problème sur l’ordinateur de bord, Tesla rappelle des centaines de milliers de voitures ! </a>
          <p class="text-sm mt-1">JDG — Problème du système informatique embarqué chez Tesla - 21 janvier 2025</p>
        </li>
        <li class="bg-white rounded shadow p-4">
          <a href="https://www.journaldunet.com/mobilites/1531389-automobile-la-revolution-des-reseaux-embarques/" class="text-corail font-bold hover:underline" target="_blank">👉 Automobile : la révolution des réseaux embarqués</a>
          <p class="text-sm mt-1">JDN — Des avancées majeures pour l'informatique embarqué - 01 juillet 2024</p>
        </li>
      </ul>
    </section>

    <!-- Outils -->
    <section>
      <h2 class="text-2xl font-semibold text-fonce mb-4">🔧 Outils et sources utilisés</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white p-4 rounded shadow">
          <h3 class="font-bold text-corail">Feedly</h3>
          <p>Lecteur RSS pour suivre les blogs tech, magazines, etc.</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
          <h3 class="font-bold text-corail">Réseaux sociaux et Newsletters</h3>
          <p>Youtube, Instagram, X...</p>
        </div>
      </div>
    </section>

  </main>

  <!-- Footer -->
  <footer class="bg-fonce text-pastel text-center py-4">
    <p>&copy; 2025 - Lucas Laulanet | Tous droits réservés</p>
  </footer>

</body>
</html>
