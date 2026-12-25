 

<?php 
  require __DIR__.'/db.php';
    try {
   
    $sql = "SELECT * FROM categorie";
    $stm = $pdo -> query($sql);
    $categorie = $stm->fetchAll();
    // echo ($categorie);
    } catch (PDOException $e) {
      echo $e->getMessage() . 'Test';
    }

    try {
    
    $sql = "SELECT * FROM produit";
    $stm = $pdo -> query($sql);
    $produit = $stm->fetchAll();
    // echo ($produit);
    } catch (PDOException $e) {
      echo $e->getMessage() . 'Test';
    }

     try {
    
    $sql = "SELECT * FROM tags";
    $stm = $pdo -> query($sql);
    $tags = $stm->fetchAll();
    // echo ($tags);
    } catch (PDOException $e) {
      echo $e->getMessage() . 'Test';
    }
    //  try {
    
    //  $sql = "SELECT tags.nom AS Tags FROM produit
    //     LEFT JOIN produit_tag ON produits.id = produit_tag.produit_id
    //     LEFT JOIN tags ON produit_tag.tag_id = tags.id
    //     GROUP BY produits.id";
    //  $stmt = $pdo->query($sql);
    // $produits = $stmt->fetchAll();
    // echo ($tags);
    // } catch (PDOException $e) {
    //   echo $e->getMessage() . 'Test';
    // }

   
        

?>






<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Backoffice E-commerce</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

  <!-- Barre de navigation -->
  <header class="bg-white border-b border-gray-200 px-6 py-4 flex justify-around items-center">
    <h1 class="text-2xl font-bold tracking-tight">You<span class="text-emerald-400">Shop</span></h1>
    <nav class="space-x-6 text-sm font-medium">
      <a href="#categories" class="text-gray-600 hover:text-blue-600">Catégories</a>
      <a href="#tags" class="text-gray-600 hover:text-blue-600">Tags</a>
      <a href="#produits" class="text-gray-600 hover:text-blue-600">Produits</a>
    </nav>
  </header>

  <main class="max-w-7exl mx-auto p-6 space-y-10">

    <!-- Messages de validation (Exemples statiques : Succès et Erreur) -->
    <!-- <div class="space-y-3">
      <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded text-sm">
        <strong>Succès :</strong> L'élément a été enregistré avec succès.
      </div>
      <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded text-sm">
        <strong>Erreur :</strong> Veuillez remplir tous les champs obligatoires correctement.
      </div>
    </div> -->
    <div class="grid grid-cols-2 gap-4 ">
    <!-- 1. GESTION DES CATÉGORIES -->
    <section id="categories" class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
      <h2 class="text-lg font-bold mb-4 pb-2 border-b border-gray-100">Gestion des Catégories</h2>

      <form class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
        <div>
          <label class="block text-sm font-medium mb-1">Nom de la catégorie *</label>
          <input type="text" required placeholder="Ex: Électronique"
                 class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Description</label>
          <input type="text" placeholder="Courte description"
                 class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
        </div>
        <div>
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700 w-full md:w-auto">
            Ajouter la catégorie
          </button>
        </div>
      </form>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm border-collapse">
          <thead>
            <tr class="bg-gray-50 border-b border-gray-200 text-gray-600">
              <th class="p-3">ID</th>
              <th class="p-3">Nom</th>
              <th class="p-3">Description</th>
              <th class="p-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <?php foreach ($categorie as  $categ):?>
              <tr>
                <td class="p-3"><?php echo $categ['id'] ?></td>
                <td class="p-3 font-medium"><?php echo $categ['nom'] ?></td>
                <td class="p-3 text-gray-500"><?php echo $categ['descriptions'] ?></td>
                <td class="p-3 text-right  " >
                  <a href="#" class="border rounded-lg bg-blue-600 text-white font-bold py-2 px-4 rounded flex justify-center items-center hover:underline  ">Modifier</a>
                <form method="POST" action="delete.php" >
                  <input type="hidden" name='id' value='<?php echo $categ['id'] ?>'>
                  <button class="border rounded-lg bg-red-500 text-white font-bold py-2 px-6 rounded flex justify-center items-center hover:underline">Supprimer</button>
                  </form>
                </td>
              </tr>
            <?php endforeach;?>
            <!-- <tr>
              <td class="p-3">2</td>
              <td class="p-3 font-medium">Vêtements</td>
              <td class="p-3 text-gray-500">Mode homme et femme</td>
              <td class="p-3 text-right space-x-2">
                <a href="#" class="text-blue-600 hover:underline">Modifier</a>
                <a href="#" class="text-red-600 hover:underline">Supprimer</a>
              </td>
            </tr> -->
          </tbody>
        </table>
      </div>
    </section>

    <!-- 2. GESTION DES TAGS (Nom et Description) -->
    <section id="tags" class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
      <h2 class="text-lg font-bold mb-4 pb-2 border-b border-gray-100">Gestion des Tags</h2>

      <form class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
        <div>
          <label class="block text-sm font-medium mb-1">Nom du tag *</label>
          <input type="text" required placeholder="Ex: Promo"
                 class="w-full border border-red-400 rounded px-3 py-2 text-sm focus:outline-none focus:border-red-500">
          <p class="text-xs text-red-600 mt-1">Ce champ est obligatoire.</p>
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Description</label>
          <input type="text" placeholder="Ex: Articles en réduction"
                 class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
        </div>
        <div class="md:pt-6">
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700 w-full md:w-auto">
            Ajouter le tag
          </button>
        </div>
      </form>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm border-collapse">
          <thead>
            <tr class="bg-gray-50 border-b border-gray-200 text-gray-600">
              <th class="p-3">ID</th>
              <th class="p-3">Nom du tag</th>
              <th class="p-3">Description</th>
              <th class="p-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
          <?php foreach ($tags as  $tag): ?>
            <tr>
              <td class="p-3"><?php echo $tag['id'] ?></td>
              <td class="p-3"><span class="text-gray-700  text-xs font-medium"><?php echo $tag['nom'] ?></span></td>
              <td class="p-3 text-gray-500"><?php echo $tag['descriptions'] ?></td>
              <td class="p-3 text-right " method="POST" action="delete.php">
                <a href="#" class="border rounded-lg bg-blue-600 text-white font-bold py-2 px-4 rounded flex justify-center items-center hover:underline">Modifier</a>
                <a href="#" class="border rounded-lg bg-red-500 text-white font-bold py-2 px-6 rounded flex justify-center items-center hover:underlinee">Supprimer</a>
              </td>
            </tr>
          <?php endforeach;?>
            <!-- <tr>
              <td class="p-3">2</td>
              <td class="p-3"><span class="bg-gray-200 text-gray-700 px-2 py-1 rounded text-xs font-medium">Nouveau</span></td>
              <td class="p-3 text-gray-500">Produits récemment ajoutés</td>
              <td class="p-3 text-right space-x-2">
                <a href="#" class="text-blue-600 hover:underline">Modifier</a>
                <a href="#" class="text-red-600 hover:underline">Supprimer</a>
              </td>
            </tr> -->
          </tbody>
        </table>
      </div>
    </section>
    </div>
    <!-- 3. GESTION DES PRODUITS & ASSOCIATION -->
    <section id="produits" class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
      <h2 class="text-lg font-bold mb-4 pb-2 border-b border-gray-100">Gestion des Produits</h2>

      <form class="mb-8 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium mb-1">Nom du produit *</label>
            <input type="text" required placeholder="Ex: Casque Bluetooth"
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Prix (DH) *</label>
            <input type="number" step="0.01" min="0" required placeholder="Ex: 299.00"
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">Stock *</label>
            <input type="number" min="0" required placeholder="Ex: 15"
                   class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500">
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Description</label>
          <textarea rows="2" placeholder="Détails du produit..."
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:border-blue-500"></textarea>
        </div>

        <!-- Association des données : Catégorie & Tags multiples -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
          <div>
            <label class="block text-sm font-medium mb-1">Catégorie associée *</label>
            <select required class="w-full border border-gray-300 rounded px-3 py-2 text-sm bg-white focus:outline-none focus:border-blue-500">
              <option value="">-- Choisir une catégorie --</option>
              <option value="1">Électronique</option>
              <option value="2">Vêtements</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium mb-2">Tags associés (plusieurs choix possibles)</label>
            <div class="flex flex-wrap gap-4 text-sm">
              <label class="inline-flex items-center space-x-2">
                <input type="checkbox" name="tags[]" value="1" class="rounded border-gray-300 text-blue-600">
                <span>Promo</span>
              </label>
              <label class="inline-flex items-center space-x-2">
                <input type="checkbox" name="tags[]" value="2" class="rounded border-gray-300 text-blue-600">
                <span>Nouveau</span>
              </label>
              <label class="inline-flex items-center space-x-2">
                <input type="checkbox" name="tags[]" value="3" class="rounded border-gray-300 text-blue-600">
                <span>Populaire</span>
              </label>
            </div>
          </div>
        </div>

        <div class="pt-2">
          <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded text-sm hover:bg-blue-700">
            Enregistrer le produit
          </button>
        </div>
      </form>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm border-collapse">
          <thead>
            <tr class="bg-gray-50 border-b border-gray-200 text-gray-600">
              <th class="p-3">Produit</th>
              <th class="p-3">Prix</th>
              <th class="p-3">Stock</th>
              <th class="p-3">Catégorie</th>
              <th class="p-3">Tags</th>
              <th class="p-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr>
              <?php foreach ($produit as  $prod): ?>
              <td class="p-3 font-medium"><?php echo $prod['nom'] ?></span></td>
              <td class="p-3"><?php echo $prod['prix'] ?></span></td>
              <td class="p-3"><?php echo $prod['quantite'] ?></td>
              <td class="p-3"><?php echo $prod['categorie_id'] ?></td>
              <td class="p-3 space-x-1"> 
                <span class="bg-gray-200 text-gray-700 px-2 py-0.5 rounded text-xs"><?php echo $prod['tag'] ?></span>
                <span class="bg-gray-200 text-gray-700 px-2 py-0.5 rounded text-xs">Populaire</span>
              </td>
              <td class="p-3 text-right  "method="POST" >
                <a href="#" class="border rounded-lg bg-blue-600 text-white font-bold py-2 px-4 rounded flex justify-center items-center hover:underline">Modifier</a>
                <a href="#" class="border rounded-lg bg-red-500 text-white font-bold py-2 px-6 rounded flex justify-center items-center hover:underline" action="delete.php" type="submit">Supprimer</a>
              </td>
              <?php endforeach;?>
            </tr>
            <!-- <tr>
              <td class="p-3 font-medium">T-shirt Coton</td>
              <td class="p-3">120.00 DH</td>
              <td class="p-3">40</td>
              <td class="p-3">Vêtements</td>
              <td class="p-3 space-x-1">
                <span class="bg-gray-200 text-gray-700 px-2 py-0.5 rounded text-xs">Nouveau</span>
              </td>
              <td class="p-3 text-right space-x-2">
                <a href="#" class="text-blue-600 hover:underline">Modifier</a>
                <a href="#" class="text-red-600 hover:underline">Supprimer</a>
              </td>
            </tr> -->
          </tbody>
        </table>
      </div>
    </section>

  </main>

</body>
</html>