<?php
require_once '../views/RedirectView.php';
class LogoutController{
    public function logout($get){
        setcookie(session_name(), '', 100);
        session_unset();
        session_destroy();
        return new RedirectView('/photo/new',303,new loggedinmodel());
            
    }
}