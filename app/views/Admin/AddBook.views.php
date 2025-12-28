

<?php

$errors="";

if(isset($_SESSION['error'])){
   $errors=$_SESSION['error'];
}

unset($_SESSION['error']);

?>










<section class="container mx-auto py-20">
  <h2 class="text-3xl font-extrabold mb-20 mt-10 text-center text-blue-600">Ajouter un Livre</h2>

  <form class="max-w-xl mx-auto bg-white p-8 shadow-lg rounded-xl space-y-6" method="post" action="/AddBook">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">
    
    <!-- Champ Titre -->
    <div>
      <input type="text" placeholder="Titre du livre" name="title"
             class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      <?php if(!empty($errors["title"])): ?>
        <p class="text-red-500 text-sm mt-1"><?php echo htmlspecialchars($errors["title"]); ?></p>
      <?php endif; ?>
    </div>

    <!-- Champ Auteur -->
    <div>
      <input type="text" placeholder="Auteur" name="author"
             class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      <?php if(!empty($errors["author"])): ?>
        <p class="text-red-500 text-sm mt-1"><?php echo htmlspecialchars($errors["author"]); ?></p>
      <?php endif; ?>
    </div>

    <!-- Champ Année -->
    <div>
      <input type="text" placeholder="Année" name="year"
             class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      <?php if(!empty($errors["year"])): ?>
        <p class="text-red-500 text-sm mt-1"><?php echo htmlspecialchars($errors["year"], ); ?></p>
      <?php endif; ?>
    </div>

    <!-- Champ Statut -->
    <div>
 

    <!-- Bouton -->
    <button name="btn"
            class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
      Envoyer
    </button>
  </form>
</section>

























?>