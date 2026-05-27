<?php
require_once '../DB.php';

class loginservice{
    public function login($login,$pass){
        $response = DB::get();
        $user = $response->users->findOne(['login' => $login]);
            if (!(isset($user) && password_verify($pass, $user->password))) {
                return null;
            }
            return $user;
    }
}