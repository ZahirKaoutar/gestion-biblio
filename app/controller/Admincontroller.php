<?php


include_once __DIR__ . "/../model/Book.php";
include_once  __DIR__ . "/../model/Reader.php";
include_once  __DIR__ . "/../model/Brow.php";
include_once __DIR__ ."/../CSRF.php";

class Admincontroller {
     
    public $error = [
        "author" => "",
        "year"   => "",
        "title"  => "",
        "status" => ""
    ];

    public $success = "";
      private $db;

    public function __construct() {
        $this->db = new Data();
    }


    public function AfficherLivre(){
          $req = "SELECT * FROM books ";
        $stm = $this->db->connect()->prepare($req);
        $stm->execute();
        $data = $stm->fetchAll(PDO::FETCH_ASSOC);
         $books = [];
        for($i=0;$i<count($data);$i++){
            $book= new Book(
            $data[$i]['title'],
            $data[$i]['author'],
            $data[$i]['year'],
             $data[$i]['status'],
            $data[$i]['id'],
            
        );
            array_push($books,$book);

        }
        

            
            $_SESSION['listbooks'] = $books;
            $content=__DIR__ ."/../views/Admin/Listbook.views.php";
            include __DIR__  ."/../template/Layout.php";
        
    }
   

    public function AddBook() {
         if ($_SERVER["REQUEST_METHOD"] === "GET") {
            genrerCSRF();
            $content = __DIR__ . "/../views/Admin/AddBook.views.php";
            include __DIR__ . "/../template/Layout.php";
            exit;
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) { 
                die("CSRF token invalide !"); }

            $author = trim($_POST['author']);
            $year   = trim($_POST['year']);
            $title  = trim($_POST['title']);
            

            if (empty($title)) {
                $this->error["title"] = "Champ titre obligatoire";
            }

            if (empty($year)) {
                $this->error["year"] = "Champ année obligatoire";
            }

            if (empty($author)) {
                $this->error["author"] = "Champ auteur obligatoire";
            }

         

            

            if (
                empty($this->error['author']) &&
                empty($this->error['year']) &&
                empty($this->error['title'])
                
            ) {

                $req = "INSERT INTO books (author, year, title)
                        VALUES (?, ?, ?)";
                $stm = $this->db->connect()->prepare($req);
               

                
               $stm->bindParam(1, $author, PDO::PARAM_STR);
               $stm->bindParam(2, $year, PDO::PARAM_STR);
               $stm->bindParam(3, $title, PDO::PARAM_STR);
              

                $stm->execute();

                $_SESSION['success'] = "Livre ajouté avec succès";
                header("Location:/AfficheBook");
                exit;

            } else {
                $_SESSION['error'] = $this->error;
                header("Location:/AddBook");
                exit;
            }
        }
    }

    public function VoirDetaille($id) {

        $req = "SELECT * FROM books WHERE id = ?";
        $stm = $this->db->connect()->prepare($req);
        $stm->bindParam(1, $id, PDO::PARAM_INT);
        $stm->execute();

        $_SESSION['book'] = $stm->fetch(PDO::FETCH_ASSOC);
    }

    public function Supprimer($id) {
        if($_SERVER['REQUEST_METHOD']==="POST"){
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) { die("CSRF token invalide !"); }
            
       // Supprimer les emprunts liés au livre
        $req = "DELETE FROM borrows WHERE bookId = ?";
        $stm = $this->db->connect()->prepare($req);
        $stm->bindParam(1, $id, PDO::PARAM_INT);
        $stm->execute();

        // Ensuite supprimer le livre
        $req = "DELETE FROM books WHERE id = ?";
        $stm = $this->db->connect()->prepare($req);
        $stm->bindParam(1, $id, PDO::PARAM_INT);
        $stm->execute();


        $_SESSION['delete'] = "Livre supprimé";
        header("Location:/AfficheBook");
        exit;
        }

    }

   public function ModifierBook($id) {
    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        genrerCSRF();

         $req = "SELECT * FROM books WHERE id = ?";
        $stm = $this->db->connect()->prepare($req);
        $stm->bindParam(1, $id, PDO::PARAM_INT);
        $stm->execute();
        $data = $stm->fetch(PDO::FETCH_ASSOC);
        
        $livre = new Book(
            $data['title'],
            $data['author'],
            $data['year'],
            $data['status'],
            $data['id']
        );
        $_SESSION['Mod'] = $livre;
        $content = __DIR__ . "/../views/Admin/Modd.views.php";
        include __DIR__ . "/../template/Layout.php";
        exit;
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) { die("CSRF token invalide !"); }

        $author = trim($_POST['author']);
        $year   = trim($_POST['year']);
        $title  = trim($_POST['title']);
        $status = trim($_POST['status']);

        if (empty($title))  $this->error["title"]  = "Champ titre obligatoire";
        if (empty($year))   $this->error["year"]   = "Champ année obligatoire";
        if (empty($author)) $this->error["author"] = "Champ auteur obligatoire";
        if (empty($status)) $this->error["status"] = "Champ statut obligatoire";

        if (
            empty($this->error['author']) &&
            empty($this->error['year']) &&
            empty($this->error['title']) &&
            empty($this->error['status'])
        ) {
            $req = "UPDATE books 
                    SET author = ?, title = ?, year = ?, status = ?
                    WHERE id = ?";
            $stm = $this->db->connect()->prepare($req);

            $stm->bindParam(1, $author, PDO::PARAM_STR);
            $stm->bindParam(2, $title, PDO::PARAM_STR);
            $stm->bindParam(3, $year, PDO::PARAM_STR);
            $stm->bindParam(4, $status, PDO::PARAM_STR);
            $stm->bindParam(5, $id, PDO::PARAM_INT);

            $stm->execute();

            $_SESSION['mod'] = "Livre modifié avec succès";
            header("Location:/AfficheBook");
            exit();
        } else {
            $_SESSION["moderror"] = $this->error;
            header("Location:/ModBook?id=" . $id);
            exit();
        }
    }
}


    public function AfficherReader() {
        $req = "SELECT * FROM users WHERE role = 'reader'";
        $stm = $this->db->connect()->prepare($req);
        $stm->execute();
        $data = $stm->fetchAll(PDO::FETCH_ASSOC);
         $readers = [];
        for($i=0;$i<count($data);$i++){
            $reader= new Reader(
            $data[$i]['id'],
            $data[$i]['firstName'],
            $data[$i]['lastName'],
            $data[$i]['email'],
            $data[$i]['password'],
            $data[$i]['role']
        );
            array_push($readers,$reader);

        }
        

            
            $_SESSION['listreader'] = $readers;
            $content=__DIR__ ."/../views/Admin/ListReader.views.php";
            include __DIR__  ."/../template/Layout.php";
        

    }
   public function profile(){
    if(isset($_SESSION['Admin'])){
        // Compter le nombre de livres
        $req = "SELECT COUNT(*) as total FROM books";
        $stm = $this->db->connect()->prepare($req);
        $stm->execute();
        $data = $stm->fetch(PDO::FETCH_ASSOC);
        $_SESSION['nmLivre'] = $data['total']; // nombre de livres

        $content = __DIR__ . "/../views/profile.views.php";
        include __DIR__ . "/../template/Layout.php";

    } else {
        // Compter le nombre d'emprunts du lecteur
        $req = "SELECT COUNT(*) as total FROM borrows WHERE readerId = ?";
        $stm = $this->db->connect()->prepare($req);
        $id = $_SESSION['reader']->getId(); // attention à la casse
        $stm->bindParam(1, $id, PDO::PARAM_INT);
        $stm->execute();
        $data = $stm->fetch(PDO::FETCH_ASSOC);
        $_SESSION['nmbemprunt'] = $data['total']; // nombre d'emprunts

        $content = __DIR__ . "/../views/profile.views.php";
        include __DIR__ . "/../template/Layout.php";
    }
}

   public function voirEmpruntes() {
    $req = "SELECT b.id, 
                   u.firstName, u.lastName, 
                   bk.title, bk.author, 
                   b.borrowDate, b.returnDate
            FROM borrows b
            JOIN users u ON b.readerId = u.id
            JOIN books bk ON b.bookId = bk.id";
    
    $stm = $this->db->connect()->prepare($req);
    $stm->execute();
    $data = $stm->fetchAll(PDO::FETCH_ASSOC);

    $emprunts = []; 
    foreach ($data as $row) {
        $emprunts[] = [
            'id'          => $row['id'],
            'lecteur'     => $row['firstName'] . ' ' . $row['lastName'],
            'livre'       => $row['title'],
            'auteur'      => $row['author'],
            'borrowDate'  => $row['borrowDate'],
            'returnDate'  => $row['returnDate']
        ];
    }

    $_SESSION["emprunts"] = $emprunts;

    $content = __DIR__ . "/../views/Admin/ListeEmprunt.views.php"; 
    include __DIR__ . "/../template/Layout.php";
}

}
