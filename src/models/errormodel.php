<?php
require_once 'loggedinmodel.php';
class errormodel extends loggedinmodel{
    public $error;
    public $message;
    public function __construct($error,$message){
        $this->error=$error;
        $this->message=$message;
        parent::__construct();
    }
}