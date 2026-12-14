<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\CustomerProfile;
use App\Providers\View;
use App\Providers\Validator;

class AuthController
{

    public function create()
    {
        return View::render('auth/create');
    }

    public function store(array $data)
    {

        $val = new Validator;

        $val->field('username', $data['username'])->max(50)->required()->email();
        $val->field('password', $data['password'])->max(20)->min(6);

        if ($val->isSuccess()) {
            $user = new User;
            if ($user->checkUser($data['username'], $data['password'])) {

                // Créer le profil propriétaire s'il est manquant
                if ($_SESSION['user_role'] === 'owner') {

                    try {
                        $profile = new CustomerProfile;
                        $userId = (int)$_SESSION['user_id'];

                        if (!$profile->selectByUser($userId)) {

                            $sql = "INSERT INTO customer_profiles (user_id)
                                    VALUES (:user_id)";

                            $stmt = $profile->prepare($sql);

                            if (!$stmt->execute(['user_id' => $userId])) {
                                throw new \Exception('Profile creation failed');
                            }
                        }

                    } catch (\Exception $e) {

                        $_SESSION = [];
                        session_destroy();

                        return View::render('error', [
                            'msg' => 'Impossible de créer le profil propriétaire.'
                        ]);
                    }
                }

                return View::redirect('');
            } else {
                $errors['message'] = "Please check your credentials";
                return View::render('auth/create', ['errors' => $errors, 'user' => $data]);
            }

        } else {
            $errors = $val->getErrors();
            return View::render('auth/create', ['errors' => $errors, 'user' => $data]);
        }
    }

    public function delete()
    {
        session_destroy();
        return View::redirect('login');
    }
}
