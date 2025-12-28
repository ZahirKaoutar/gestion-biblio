<?php

class Router {
    public function handleRequest() {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        switch ($uri) {
            case '/':
                require_once "controller/HomeController.php";
                $controller = new HomeController();
                $controller->index();
                break;

            case '/Authregister':
                require_once "controller/AuthController.php";
                $controller = new Auth();
                $controller-> register() ;

                break;

            case '/AuthLogin':
                require_once "controller/AuthController.php";
                $controller = new Auth();
                $controller->login();
                break;
            case '/AuthLogout':
                require_once "controller/LogoutController.php";
                $controller = new LogoutController();
                $controller->Logout();
                break;
              case '/Admin':
                require_once "controller/AdminController.php";
                $controller = new Admincontroller();
                $controller->AfficherReader();
                break;
             case '/Deletebook':
                require_once "controller/AdminController.php";
                $controller = new Admincontroller();
                $controller->Supprimer($_POST['id']);
                break;
             case '/AddBook':
                require_once "controller/AdminController.php";
                $controller = new Admincontroller();
                $controller->AddBook();
                break;
            case '/Emprunt':
                require_once "controller/AdminController.php";
                $controller = new Admincontroller();
                $controller->voirEmpruntes();
                break;
              case '/ModBook':
                require_once "controller/AdminController.php";
                $controller = new Admincontroller();
                if($_SERVER['REQUEST_METHOD']==='GET'){
                     $controller->ModifierBook($_GET['id']);
                    
                }else{
                    $controller->ModifierBook($_POST['idbook']);
                break;
                }
                
            case '/AfficheBook':
                require_once "controller/AdminController.php";
                $controller = new Admincontroller();
                $controller->AfficherLivre();
                break;
            case '/LivreReader':
                require_once "controller/ReaderController.php";
                $controller = new ReaderController();
                $controller->Listebook();
                break;
             case '/EmprunteLivre':
                require_once "controller/ReaderController.php";
                $controller = new ReaderController();
                $controller->EmprunteLivre($_POST['id']);
                break;
            case '/returnBook':
                require_once "controller/ReaderController.php";
                $controller = new ReaderController();
                $controller->returnbook($_POST['bookId']);
                break;
            case '/Detaille':
                require_once "controller/ReaderController.php";
                $controller = new ReaderController();
                $controller->VoirDetaille($_POST['id']);
                break;
            case '/BorrowHistory':
                require_once "controller/ReaderController.php";
                $controller = new ReaderController();
                $controller->BorrowHistory();
                break;
            case '/voirProfile':
                require_once "controller/ReaderController.php";
                $controller = new AdminController();
                $controller->profile();
                break;
            default:
               
    $content = __DIR__ . "/views/404.php";
    include __DIR__ . "/template/Layout.php";
    break;


           
        }
    }
}
