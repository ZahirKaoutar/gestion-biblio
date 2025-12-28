<?php






class ReaderController {

    private $db;

    public function __construct() {
        $this->db = new Data();
    }

    private function checkReader() {
        return isset($_SESSION["reader"]);
    }

    public function VoirDetaille($id) {

        if (!$this->checkReader()) {
            return;
        }

        $req = "SELECT * FROM books WHERE id = ?";
        $stm = $this->db->connect()->prepare($req);
        $stm->bindParam(1, $id, PDO::PARAM_INT);
        $stm->execute();

        $data = $stm->fetch(PDO::FETCH_ASSOC);

        if ($data) {
            $livre = new Book(
            $data['title'],
            $data['author'],
            $data['year'],
             $data['status'],
            $data['id']);
            
            
            $_SESSION['livreD'] = $livre;
            
        }
        $content=__DIR__ ."/../views/Reader/Detaille.views.php";
        include __DIR__ ."/../template/Layout.php";
    }
//     // public function  returnbook($id){
//         if (!$this->checkReader()) {
//             return;
//         }
//         $readerId = $_SESSION['reader']->getId();
//         $req = "DELETE FROM borrows WHERE bookId = ? AND readerId = ?";
//         $stm = $this->db->connect()->prepare($req);
//         $stm->bindParam(1, $id, PDO::PARAM_INT);
//         $stm->bindParam(2, $readerId, PDO::PARAM_INT);
//         $stm->execute();

//         $reqUpdate = "UPDATE books SET status = 'available' WHERE id = ?"; $stmUpdate = $this->db->connect()->prepare($reqUpdate); $stmUpdate->bindParam(1, $id, PDO::PARAM_INT); $stmUpdate->execute();
//         $_SESSION["succes"]=" le livre est returner";
//         header("Location:/LivreReader");
        
//         foreach ($_SESSION['listerLiv'] as $livre) {
//     if ($livre->getId() == $id) {
//         $livre->setStatus('available');
//     }
//     exit;
// }







//     }

    public function Listebook() {

        if (!$this->checkReader()) {
            return;
        }

        $_SESSION['listerLiv'] = [];

        $req = "SELECT * FROM books";
        $stm = $this->db->connect()->prepare($req);
        $stm->execute();

        $data = $stm->fetchAll(PDO::FETCH_ASSOC);

        foreach ($data as $row) {
            $livre = new Book(
                
                $row['title'],
                $row['author'],
                $row['year'] ,
                $row['status'] ,
                $row['id'],
                
            );
          
            $_SESSION['listerLiv'][] = $livre;
        }
        
        $id = $_SESSION['reader_id'];

        $req = "SELECT bookId, readerId FROM borrows WHERE readerId = ?";
        $stm = $this->db->connect()->prepare($req);
        $stm->bindParam(1, $id, PDO::PARAM_INT);
        $stm->execute();

        $borrows = $stm->fetchAll(PDO::FETCH_ASSOC);


$_SESSION['borrowedBooks'] = array_column($borrows, 'bookId');

          $content=__DIR__ ."/../views/Reader/ListReder.views.php";
            include __DIR__  ."/../template/Layout.php";
    }

    public function returnbook($id) {
    if (!$this->checkReader()) {
        return;
    }

    $readerId = $_SESSION['reader']->getId();

    // Mettre à jour la date de retour au lieu de supprimer
    $req = "UPDATE borrows 
            SET returnDate = NOW() 
            WHERE bookId = ? AND readerId = ? AND returnDate IS NULL";
    $stm = $this->db->connect()->prepare($req);
    $stm->bindParam(1, $id, PDO::PARAM_INT);
    $stm->bindParam(2, $readerId, PDO::PARAM_INT);
    $stm->execute();

    // Remettre le livre en disponible
    $reqUpdate = "UPDATE books SET status = 'available' WHERE id = ?";
    $stmUpdate = $this->db->connect()->prepare($reqUpdate);
    $stmUpdate->bindParam(1, $id, PDO::PARAM_INT);
    $stmUpdate->execute();

    $_SESSION["succes"] = "Le livre est retourné";

    // Redirection vers la liste des emprunts en cours
    header("Location:/LivreReader");
    exit;
}

    public function EmprunteLivre($id) {

        if (!$this->checkReader()) {
            return;
        }

        $req = "SELECT id FROM books WHERE id = ? AND status = 'available'";
        $stm = $this->db->connect()->prepare($req);
        $stm->bindParam(1, $id, PDO::PARAM_INT);
        $stm->execute();

        $book = $stm->fetch(PDO::FETCH_ASSOC);

        if ($book) {

            
            $req = "INSERT INTO borrows (readerId, bookId,borrowDate) VALUES (?, ?, NOW())";
            $stm = $this->db->connect()->prepare($req);
            $rederid=$_SESSION['reader']->getId();

            $stm->bindParam(1, $rederid, PDO::PARAM_INT);
            $stm->bindParam(2, $book['id'], PDO::PARAM_INT);
            $stm->execute();

            $req = "UPDATE books SET status = 'borrowed' WHERE id = ?";
            $stm = $this->db->connect()->prepare($req);
            $stm->bindParam(1, $id, PDO::PARAM_INT);
            $stm->execute();
             
            header("location:/LivreReader");
            exit;
        }
    }
    public function BorrowHistory() {
    if (!$this->checkReader()) {
        return;
    }

    $readerId = $_SESSION['reader']->getId();

    $req = "SELECT b.title, b.author, br.borrowDate, br.returnDate
            FROM books b
            INNER JOIN borrows br ON b.id = br.bookId
            WHERE br.readerId = ?
            ORDER BY br.borrowDate DESC";
    $stm = $this->db->connect()->prepare($req);
    $stm->bindParam(1, $readerId, PDO::PARAM_INT);
    $stm->execute();

    $history = $stm->fetchAll(PDO::FETCH_ASSOC);

    $_SESSION['borrowHistory'] = $history;

    $content = __DIR__ . "/../views/Reader/HistriqueEmp.views.php";
    include __DIR__ . "/../template/Layout.php";
}

}
