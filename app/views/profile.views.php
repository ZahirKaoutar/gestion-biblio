<?php
$admin  = $_SESSION['Admin']  ?? null;
$reader = $_SESSION['reader'] ?? null;
?>

<section class="flex flex-col gap-20 p-10 w-full h-full bg-blue-600 lg:w-[20%] md:w-[40%] md:h-full md:bg-blue-600 p-6 rounded-lg">
    <h1 class="text-center text-white font-bold text-2xl mt-5">Profile</h1>
    
    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400" 
         class="w-[100px] h-[100px] ml-[50px] border rounded-2xl"/>
    
    <div class="ml-[20px] text-white"> 
        <h4 class="font-bold text-xl">Nom</h4> 
        <?= $admin ? $admin->getFirstName().' '.$admin->getLastName() : $reader->getFirstName().' '.$reader->getLastName(); ?>
    </div>
    
    <div class="ml-[20px] text-white"> 
        <h4 class="font-bold text-xl">Email</h4> 
        <?= $admin ? $admin->getEmail() : $reader->getEmail(); ?>
    </div>
    
    <div class="ml-[20px] text-white"> 
        <h4 class="font-bold text-xl">Role</h4> 
        <?= $admin ? $admin->getRole() : $reader->getRole(); ?>
    </div>
    
    <div class="ml-[20px] text-white"> 
        <h4 class="font-bold text-xl">Nombre de livres / emprunts</h4> 
        <?= $admin ? $_SESSION['nmLivre'] : $_SESSION['nmbemprunt']; ?>
    </div>
</section>
