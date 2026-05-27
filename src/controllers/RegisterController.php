<?php
require_once '../models/errormodel.php';
require_once '../models/loggedinmodel.php';
require_once '../buisnes/registerservice.php';
require_once '../views/Registerview.php';
require_once '../views/RedirectView.php';
class RegisterController{
    private $service;

    public function __construct() {
        $this->service = new registerservice();
    }
    public function new($get) {
        if (isset($_SESSION['error'])) {
            $model = new errormodel(false,$_SESSION['error']);
            unset($_SESSION['error']); 
        }
        else $model=new loggedinmodel();
        return new RegisterView($model);
      }
    public function registeruser($get){

        $email = $_POST['email'];
        $login = $_POST['login'];
        $pass = $_POST['pass'];
        $repass = $_POST['repass'];
        if (empty($_POST['email']) || empty($_POST['login']) || empty($_POST['pass']) || empty($_POST['repass'])) {
            $model = new errormodel(false, "All fildes must be filled");
        } else if ($pass != $repass) {
            $model = new errormodel(false, "Passwords aren't the same");
        } else if (strlen($pass) < 8 ) {
            $model = new errormodel(false, "Your password has to be at least 8 characters long ");
        } else {
            try {
                $this->service->register($email, $login, $pass);
                $model = new loggedinmodel();
            } catch (Exception $err) {
                $model = new errormodel(false, $err->getMessage());
            }
        }
        if ($model instanceof errormodel){
            $_SESSION['error']=$model->message;
            return new RedirectView('/register/new', 303,$model);
        }
        else
            //return new RedirectView('/register/new', 303);
        return new RedirectView('/photo/new', 303,$model);
        
       
    }
    
}