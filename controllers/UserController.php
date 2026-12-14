<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\CustomerProfile;
use App\Models\City;
use App\Providers\View;
use App\Providers\Validator;
use App\Providers\Auth;

class UserController {

    public function show(){

        Auth::session();
        if(!in_array($_SESSION['user_role'] ?? '', ['customer', 'owner'], true)){
            http_response_code(403);
            exit('Accès non autorisé.');
        }

        $id = $_SESSION['user_id'];

        $user = new User;
        $user = $user->selectId($id);

        $profile = new CustomerProfile;
        $profile = $profile->selectByUser($id);

        if($user && $profile){

            $cityName = '';

            if($profile['city_id']){
                $city = new City;
                $city = $city->selectId($profile['city_id']);

                if($city){
                    $cityName = $city['name'];
                }
            }

            unset($user['password_hash']);

            return View::render('user/show', [
                'user' => $user,
                'profile' => $profile,
                'cityName' => $cityName
            ]);

        }else{
            return View::render('error', [
                'msg' => 'Profil client introuvable'
            ]);
        }
    }

    public function edit(){

        Auth::session();
        if(!in_array($_SESSION['user_role'] ?? '', ['customer', 'owner'], true)){
            http_response_code(403);
            exit('Accès non autorisé.');
        }

        $id = $_SESSION['user_id'];

        $user = new User;
        $user = $user->selectId($id);

        $profile = new CustomerProfile;
        $profile = $profile->selectByUser($id);

        if($user && $profile){

            $cities = new City;
            $cities = $cities->select('name');

            unset($user['password_hash']);

            return View::render('user/edit', [
                'user' => $user,
                'profile' => $profile,
                'cities' => $cities
            ]);

        }else{
            return View::render('error', [
                'msg' => 'Profil client introuvable'
            ]);
        }
    }

    public function update(array $data){

        Auth::session();
        if(!in_array($_SESSION['user_role'] ?? '', ['customer', 'owner'], true)){
            http_response_code(403);
            exit('Accès non autorisé.');
        }

        $id = $_SESSION['user_id'];

        $user = new User;

        $profile = new CustomerProfile;
        $profile = $profile->selectByUser($id);

        if(!$user->selectId($id) || !$profile){
            return View::render('error', [
                'msg' => 'Profil client introuvable'
            ]);
        }

        $fields = [
            'first_name',
            'last_name',
            'email',
            'phone',
            'address',
            'postal_code',
            'birth_date',
            'city_id'
        ];

        foreach($fields as $field){
            if(!isset($data[$field]) || !is_string($data[$field])){
                http_response_code(422);
                return View::render('error', [
                    'msg' => 'Données invalides'
                ]);
            }

            $data[$field] = trim($data[$field]);
        }

        $val = new Validator;

        $val->field('first_name', $data['first_name'])
            ->required()->min(2)->max(45);

        $val->field('last_name', $data['last_name'])
            ->required()->min(2)->max(45);

        $val->field('email', $data['email'])
            ->required()->max(90)->email();

        $val->field('phone', $data['phone'])->max(20);

        $val->field('address', $data['address'])->max(100);

        $val->field('postal_code', $data['postal_code'])->max(15);

        $errors = $val->getErrors() ?? [];

        $existingUser = $user->unique('email', $data['email']);

        if($existingUser && $existingUser['id'] != $id){
            $errors['email'] = 'Ce courriel est déjà utilisé.';
        }

        $cities = new City;

        if($data['city_id'] !== ''){
            if(!ctype_digit($data['city_id']) ||
                !$cities->selectId($data['city_id'])){
                $errors['city_id'] = 'Ville invalide.';
            }
        }

        if($data['birth_date'] !== ''){

            $date = \DateTime::createFromFormat(
                '!Y-m-d',
                $data['birth_date']
            );

            if(!$date ||
                $date->format('Y-m-d') !== $data['birth_date'] ||
                $date > new \DateTime('today')){

                $errors['birth_date'] = 'Date de naissance invalide.';
            }
        }

        if(empty($errors)){

            $userData = [
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email']
            ];

            $profileData = [
                'phone' => $data['phone'],
                'address' => $data['address'],
                'postal_code' => $data['postal_code'],
                'birth_date' => $data['birth_date'] ?: null,
                'city_id' => $data['city_id'] ?: null,
                'user_id' => $id
            ];

            try{

                $user->beginTransaction();

                if(!$user->update($userData, $id)){
                    throw new \Exception('User update failed');
                }

                $sql = "UPDATE customer_profiles
                    SET phone = :phone,
                        address = :address,
                        postal_code = :postal_code,
                        birth_date = :birth_date,
                        city_id = :city_id
                    WHERE user_id = :user_id";

                $stmt = $user->prepare($sql);

                if(!$stmt->execute($profileData)){
                    throw new \Exception('Profile update failed');
                }

                $user->commit();

            }catch(\Throwable $e){

                if($user->inTransaction()){
                    $user->rollBack();
                }

                return View::render('error', [
                    'msg' => 'Impossible de modifier le profil.'
                ]);
            }

            $_SESSION['user_name'] =
                $data['first_name'].' '.$data['last_name'];

            return View::redirect('user');

        }else{

            $cities = $cities->select('name');

            return View::render('user/edit', [
                'errors' => $errors,
                'user' => $data,
                'profile' => $data,
                'cities' => $cities
            ]);
        }
    }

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
