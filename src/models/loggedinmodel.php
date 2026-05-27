<?php
class loggedinmodel{
    public $user_id;
    public $username;

    public function __construct(){
        if(isset($_SESSION['user_id'])){
            $this->user_id=$_SESSION['user_id'];
            $this->username=$_SESSION['username'];
        }
        
    }
}