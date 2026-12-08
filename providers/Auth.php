<?php
namespace App\Providers;
use App\Providers\View;

class Auth{

    static public function session(){
        if(isset($_SESSION['fingerPrint']) and
            $_SESSION['fingerPrint'] == md5($_SERVER['HTTP_USER_AGENT'].$_SERVER['REMOTE_ADDR'])){
            return true;
        }else{
            View::redirect('login');
            exit;
        }
    }

    static public function privilege(string $role){
        self::session();

        if(isset($_SESSION['user_role']) and
            $_SESSION['user_role'] === $role){
            return true;
        }else{
            http_response_code(403);
            exit('Accès non autorisé.');
        }
    }
}
