<?php

namespace App\Models;

use App\Models\CRUD;

class User extends CRUD{

    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password_hash',
        'role'
    ];

    public function hashPassword(string $password, $cost = 10):string {
        $options = [
            'cost' => $cost
        ];

        return password_hash($password, PASSWORD_BCRYPT, $options);
    }

    public function checkUser(string $email, string $password):bool{

        $user = $this->unique('email', $email);

        if($user){
            if(password_verify($password, $user['password_hash'])){

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'].' '.$user['last_name'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['fingerPrint'] = md5($_SERVER['HTTP_USER_AGENT'].$_SERVER['REMOTE_ADDR']);

                return true;

            }else{
                return false;
            }
        }else{
            return false;
        }
    }
}
