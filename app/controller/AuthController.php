<?php

include __DIR__ . "/../config/Database.php";


class Auth {
   


    public $error = [
        "firstname" => "",
        "lastname"  => "",
        "email"     => "",
        "password"  => ""
    ];

    public $success = "";
    private $db;

    public function __construct() {
        $this->db = new Data();
    }

    public function register() {
            if ($_SERVER["REQUEST_METHOD"] === "GET") {
            $content = __DIR__ . "/../views/register.views.php";
            include __DIR__ . "/../template/Layout.php";
            exit;
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $firstname = trim($_POST['firstname']);
            $lastname  = trim($_POST['lastname']);
            $email     = trim($_POST['email']);
            $password  = trim($_POST['password']);

            if (empty($firstname)) {
                $this->error["firstname"] = "Vous avez oublié de remplir le champ.";
            }

            if (empty($lastname)) {
                $this->error["lastname"] = "Vous avez oublié de remplir le champ.";
            }

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->error["email"] = "Email invalide.";
            }

            if (empty($password)) {
                $this->error["password"] = "Mot de passe obligatoire.";
            }

           
           if (
                empty($this->error['firstname']) && empty($this->error['lastname']) && empty($this->error['email']) && empty($this->error['password'])) {

                $password = password_hash($password, PASSWORD_DEFAULT);

            
                $req = "INSERT INTO users (firstName, lastName, email, password)
                        VALUES (?, ?, ?, ?)";
                $stm = $this->db->connect()->prepare($req);
                $stm->bindParam(1, $firstname, PDO::PARAM_STR);
                $stm->bindParam(2, $lastname, PDO::PARAM_STR);
                $stm->bindParam(3, $email, PDO::PARAM_STR);
                $stm->bindParam(4, $password, PDO::PARAM_STR);
                $stm->execute();

                $this->success = "Vous devenez membre.";
                $_SESSION['success'] = $this->success;
                header("Location: /AuthLogin");
                exit();

            } else {
                $_SESSION['error'] = $this->error;
                 header("Location: /Authregister");
                exit();
            }
        }
    }

    public function login() {
          if ($_SERVER["REQUEST_METHOD"] === "GET") {
            $content = __DIR__ . "/../views/login.views.php";
            include __DIR__ . "/../template/Layout.php";
            exit;
        }

        $errors = ["login" => ""];

     
        if (isset($_POST["btn"])) {

            $email = trim($_POST["email"]);
            
            
            $passwordPlain = trim($_POST["password"]);
            
            

            $req = "SELECT * FROM users WHERE email = ?";
            $stm = $this->db->connect()->prepare($req);

            $stm->bindParam(1, $email, PDO::PARAM_STR);
            $stm->execute();
          

           
            $data = $stm->fetch(PDO::FETCH_ASSOC);

         
            
            
           

            if ($data && password_verify($passwordPlain, $data["password"])) {
                if($data['role']==="admin"){
                 $user=new Admin($data['id'],$data['firstName'],$data['lastName'],$data['email'],$data['password'],$data['role']);
                 $_SESSION['Admin']=$user;
                  header("Location: /");
                    exit;
                }
                if($data['role']==="reader"){
                    $user=new Reader($data['id'],$data['firstname'],$data['lastName'],$data['email'],$data['password'],$data['role']);
                    $_SESSION['reader']=$user;
                    $_SESSION['reader_id'] = $data['id'];

                    header("Location: /");
                        exit;

                }

            }
                

               

             else {
                  $errors["login"] = "Email ou mot de passe incorrect";
                $_SESSION["errors"] = $errors;
               
                header("Location: /AuthLogin");
                exit;
            }
        }
    }
}
