<?php

namespace App\Controllers;

use App\Models\User;
use App\Providers\View;
use App\Providers\Validator;

class UserController {

    public function create(){
        return View::render('user/create');
    }

    public function store(array $data){

        $val = new Validator;

        $val->field('first_name', $data['first_name'])
            ->required()->min(2)->max(45);

        $val->field('last_name', $data['last_name'])
            ->required()->min(2)->max(45);

        $val->field('email', $data['email'])
            ->required()->max(90)->email()->unique('User');

        $val->field('password', $data['password'])
            ->required()->min(8)->max(20);

        if($val->isSuccess()){

            $user = new User;

            $newUser = [
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'password_hash' => $user->hashPassword($data['password']),
                'role' => 'customer'
            ];

            try {

                $user->beginTransaction();

                $userId = $user->insert($newUser);

                if(!$userId){
                    throw new \Exception('User creation failed');
                }

                $sql = "INSERT INTO customer_profiles (user_id)
                        VALUES (:user_id)";

                $stmt = $user->prepare($sql);

                if(!$stmt->execute(['user_id' => $userId])){
                    throw new \Exception('Profile creation failed');
                }

                $user->commit();

            }catch(\Throwable $e){

                if($user->inTransaction()){
                    $user->rollBack();
                }

                return View::render('error');
            }

            return View::redirect('login');

        }else{

            $errors = $val->getErrors();

            unset($data['password']);

            return View::render('user/create', [
                'errors' => $errors,
                'user' => $data
            ]);
        }
    }
}
