<?php
class Data{
    private $servername;
    private $user;
    private $password;
    private $dbnam;
    public function connect(){
        
                $this->servername="localhost";
                $this->user="root";
                $this->password="ZAHIR2004";
                $this->dbnam="biblio";
               
              try{
                            $dsn = "mysql:host={$this->servername};dbname={$this->dbnam};charset=utf8";
                        $pdo=new PDO( $dsn,$this->user,$this->password );
                        $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

                        return $pdo;
              }catch( PDOException $e){
                        echo "connection failed:".$e->getMessage();
              }

    }}

            
       

  
 

  














?>