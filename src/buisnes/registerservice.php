<?php
 require_once '../DB.php';
class registerservice{
    public function register($email,$login,$pass){
        $response = DB::get();
        if (!is_null($response->users->findOne(['login' => $login])))
            throw new Exception("User with such login already exists");
        $response->users->insertOne(['email' => $email, 'login' => $login, 'password' => password_hash($pass, PASSWORD_BCRYPT)]);
    }
}