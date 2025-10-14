<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mon entreprise</title>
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
    <h1 class="text-3xl font-bold">Mon entreprise</h1>
    <p class="mt-2">Voici tout le contenu en rapport à mon alternance</p>
  </header>
</a>
  <div class="flex-grow">
  <main class="max-w-7xl mx-auto px-4 py-10">
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    
    <section>
      <h2 class="text-2xl font-semibold text-fonce mb-4">Mutuelle Nationale Territoriale</h2>
      <ul class="space-y-4">
        <li class="bg-white rounded shadow p-4">
          <a href="https://www.mnt.fr/" class="text-corail font-bold hover:underline" target="_blank">👉 Qu'est ce que la Mutuelle Nationale Territoriale ? </a>
          <p class="text-sm mt-1">La MNT est une mutuelle spécialisée dans la protection sociale des agents des collectivités territoriales. Elle propose des solutions de santé, de prévoyance et de services adaptés aux besoins des agents du service public local.</p>
        </li> 
      </ul>
    </section>
    <section>
      <h2 class="text-2xl font-semibold text-fonce mb-4">Mes comptes-rendus hebdomadaires</h2>
      <ul class="space-y-4">
        <li class="bg-white rounded shadow p-4">
          <a href="reporting/Reporting_10_10.pdf" class="text-corail hover:underline" target="_blank">Reporting d'activité du 10/10/25</a>
          <a href="reporting/Reporting_03_10.pdf" class="text-corail hover:underline" target="_blank">Reporting d'activité du 03/10/25</a>
          <a href="reporting/Reporting_26_09.pdf" class="text-corail hover:underline" target="_blank">Reporting d'activité du 26/09/25</a>
          <a href="reporting/Reporting_19_09.pdf" class="text-corail hover:underline" target="_blank">Reporting d'activité du 19/09/25</a>
          <a href="reporting/Reporting_12_09.pdf" class="text-corail hover:underline" target="_blank">Reporting d'activité du 12/09/25</a>
          <a href="reporting/Reporting_05_09.pdf" class="text-corail hover:underline" target="_blank">Reporting d'activité du 05/09/25</a>
        </li> 
      </ul>
    </section>
     <section>
      <h2 class="text-2xl font-semibold text-fonce mb-4">Projet 1</h2>
      <ul class="space-y-4">
        <li class="bg-white rounded shadow p-4">
        </li> 
      </ul>
    </section>
    </div>
  </main>
  </div>
  <footer class="bg-fonce text-pastel text-center py-4 mt-10">
    <p>&copy; 2025 - Lucas Laulanet | Tous droits réservés</p>
  </footer>
</body>
</html>
