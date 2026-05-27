<?php
require_once '../models/errormodel.php';
require_once '../models/loggedinmodel.php';
require_once '../buisnes/loginservice.php';
require_once '../views/LoginView.php';
require_once '../views/RedirectView.php';
class LoginController{
    private $service;
    public function __construct(){
        $this->service=new loginservice;
        
    }
    public function new($get){
         if (isset($_SESSION['user_id'])) {
            //echo "co ty tu robisz?";
            return new RedirectView('/photo/new', 303,new loggedinmodel());
        }
        if (isset($_SESSION['error'])) {
            $model = new errormodel(false,$_SESSION['error']);
            unset($_SESSION['error']); 
        }
        else $model=new loggedinmodel();
        return new Loginview($model);
    }
    
    
    public function login($get){
        $pass = $_POST['pass'];
        $login = $_POST['login'];
        if ((empty($_POST['pass']) || empty($_POST['login'])) ) {
            $model = new errormodel(false, "All fildes must be filled");
            $_SESSION['error']=$model->message;  
                        return new RedirectView('/login/new', 303,$model);
          }
        if (isset($_SESSION['user_id'])) {
           //    echo "co ty tu robisz?";
            return new RedirectView('/photo/new', 303,new loggedinmodel());
        }
        $user = $this->service->login($login,$pass);
        if(isset($user)){
            $_SESSION['user_id'] = $user->_id;
            $_SESSION['username'] = $user->login;
            //echo $_SESSION['username'];
            return new RedirectView('/photo/new',303,new loggedinmodel());
        }
        else{
            
            $model=new errormodel(false,"Error during login");
            $_SESSION['error']=$model->message;
            return new RedirectView('/login/new',303,$model);
        }

    }
}