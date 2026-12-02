<?php
namespace App\Controllers;

use App\Models\User;
use App\Models\City;
use App\Models\Province;
use App\Providers\View;
use App\Providers\Validator;
use App\Models\CustomerProfile;
use App\Providers\Auth;

class UserController {

    public function create(){

        $province = new Province;
        $provinces = $province->select('name');

        $city = new City;
        $cities = $city->select('name');

        return View::render('user/create', [
            'provinces' => $provinces,
            'cities' => $cities
        ]);
    }

    public function store(array $data){

        $fields = [
            'first_name', 'last_name', 'email',
            'password', 'password_confirmation',
            'role', 'date_of_birth', 'phone',
            'address', 'postal_code', 'province_id',
            'city_id'
        ];

        foreach($fields as $field){
            if(!isset($data[$field]) || !is_string($data[$field])){
                $data[$field] = '';
            }
        }

        $val = new Validator;

        $val->field('first_name', $data['first_name'], 'Prénom')
            ->required()->min(2)->max(100);

        $val->field('last_name', $data['last_name'], 'Nom')
            ->required()->min(2)->max(100);

        $val->field('email', $data['email'], 'Courriel')
            ->required()->max(255)->email()->unique('User');

        $val->field('password', $data['password'], 'Mot de passe')
            ->required()->min(8)->max(20);

        $val->field('password_confirmation', $data['password_confirmation'], 'Confirmation du mot de passe')
            ->required();

        $val->field('role', $data['role'], 'Type de compte')
            ->required();

        $val->field('date_of_birth', $data['date_of_birth'], 'Date de naissance')
            ->required();

        $val->field('phone', $data['phone'], 'Téléphone')
            ->required()->max(20);

        $val->field('address', $data['address'], 'Adresse')
            ->required()->max(255);

        $val->field('postal_code', $data['postal_code'], 'Code postal')
            ->required()->max(10);

        $val->field('province_id', $data['province_id'], 'Province')
            ->required()->int();

        $val->field('city_id', $data['city_id'], 'Ville')
            ->required()->int();

        $errors = $val->getErrors() ?? [];

        // Vérification du type de compte

        if($data['role'] != 'client' && $data['role'] != 'proprietaire'){
            $errors['role'] = 'Le type de compte est invalide.';
        }

        // Vérification du mot de passe

        if($data['password'] != $data['password_confirmation']){
            $errors['password_confirmation'] = 'Les mots de passe ne correspondent pas.';
        }

        if(!preg_match('/[A-Z]/', $data['password']) ||
           !preg_match('/[0-9]/', $data['password'])){
            $errors['password'] = 'Le mot de passe doit contenir une majuscule et un chiffre.';
        }

        // Vérification de la date de naissance

        $date = explode('-', $data['date_of_birth']);

        if(count($date) != 3 ||
           !checkdate((int)$date[1], (int)$date[2], (int)$date[0]) ||
           $data['date_of_birth'] > date('Y-m-d')){
            $errors['date_of_birth'] = 'La date de naissance est invalide.';
        }

        // Vérification de la province et de la ville

        $province = new Province;
        $city = new City;

        if(!isset($errors['province_id'])){
            if(!$province->selectId($data['province_id'])){
                $errors['province_id'] = 'La province est invalide.';
            }
        }

        if(!isset($errors['city_id'])){

            $selectedCity = $city->selectId($data['city_id']);

            if(!$selectedCity){
                $errors['city_id'] = 'La ville est invalide.';
            }elseif($selectedCity['province_id'] != $data['province_id']){
                $errors['city_id'] = 'La ville ne correspond pas à la province sélectionnée.';
            }
        }

        // Création du compte

        if(empty($errors)){

            $user = new User;

            $data['password_hash'] = $user->hashPassword($data['password']);

            if($user->register($data)){
                return View::redirect('login');
            }else{
                $errors['registration'] = 'Impossible de créer le compte.';
            }
        }

        // Réaffichage du formulaire en cas d'erreur

        unset($data['password']);
        unset($data['password_confirmation']);
        unset($data['password_hash']);

        $provinces = $province->select('name');
        $cities = $city->select('name');

        return View::render('user/create', [
            'errors' => $errors,
            'provinces' => $provinces,
            'cities' => $cities,
            'user' => $data
        ]);
    }

    public function show(){

        Auth::session();

        $user = new User;
        $user = $user->selectId($_SESSION['user_id']);

        if($user){

            $profile = new CustomerProfile;
            $profile = $profile->unique('user_id', $user['id']);

            if($profile){

                $city = new City;
                $city = $city->selectId($profile['city_id']);

                $province = new Province;
                $province = $province->selectId($city['province_id']);

                unset($user['password_hash']);

                return View::render('user/show', [
                    'user' => $user,
                    'profile' => $profile,
                    'city' => $city,
                    'province' => $province
                ]);

            }else{
                echo 'Profil introuvable.';
            }

        }else{
            echo 'Utilisateur introuvable.';
        }
    }

    public function edit(){

        Auth::session();

        $user = new User;
        $user = $user->selectId($_SESSION['user_id']);

        if($user){

            $profile = new CustomerProfile;
            $profile = $profile->unique('user_id', $user['id']);

            if($profile){

                $city = new City;
                $selectedCity = $city->selectId($profile['city_id']);
                $cities = $city->select('name');

                $province = new Province;
                $provinces = $province->select('name');

                unset($user['password_hash']);

                $user['phone'] = $profile['phone'];
                $user['address'] = $profile['address'];
                $user['date_of_birth'] = $profile['date_of_birth'];
                $user['postal_code'] = $profile['postal_code'];
                $user['city_id'] = $profile['city_id'];
                $user['province_id'] = $selectedCity['province_id'];

                return View::render('user/edit', [
                    'user' => $user,
                    'cities' => $cities,
                    'provinces' => $provinces
                ]);

            }else{
                echo 'Profil introuvable.';
            }

        }else{
            echo 'Utilisateur introuvable.';
        }
    }

    public function update(array $data){

        Auth::session();

        $id = $_SESSION['user_id'];

        $user = new User;
        $currentUser = $user->selectId($id);

        $profile = new CustomerProfile;
        $currentProfile = $profile->unique('user_id', $id);

        if(!$currentUser || !$currentProfile){
            echo 'Profil introuvable.';
            return;
        }

        $fields = [
            'first_name', 'last_name', 'email',
            'date_of_birth', 'phone', 'address',
            'postal_code', 'province_id', 'city_id'
        ];

        foreach($fields as $field){
            if(!isset($data[$field]) || !is_string($data[$field])){
                $data[$field] = '';
            }

            $data[$field] = trim($data[$field]);
        }

        $val = new Validator;

        $val->field('first_name', $data['first_name'], 'Prénom')
            ->required()->min(2)->max(100);

        $val->field('last_name', $data['last_name'], 'Nom')
            ->required()->min(2)->max(100);

        $val->field('email', $data['email'], 'Courriel')
            ->required()->max(255)->email();

        $val->field('date_of_birth', $data['date_of_birth'], 'Date de naissance')
            ->required();

        $val->field('phone', $data['phone'], 'Téléphone')
            ->required()->max(20);

        $val->field('address', $data['address'], 'Adresse')
            ->required()->max(255);

        $val->field('postal_code', $data['postal_code'], 'Code postal')
            ->required()->max(10);

        $val->field('province_id', $data['province_id'], 'Province')
            ->required()->int();

        $val->field('city_id', $data['city_id'], 'Ville')
            ->required()->int();

        $errors = $val->getErrors() ?? [];

        // Vérification du courriel

        $existingUser = $user->unique('email', $data['email']);

        if($existingUser && $existingUser['id'] != $id){
            $errors['email'] = 'Ce courriel est déjà utilisé.';
        }

        // Vérification de la date de naissance

        $date = explode('-', $data['date_of_birth']);

        if(!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['date_of_birth']) ||
        count($date) != 3 ||
        !checkdate((int)$date[1], (int)$date[2], (int)$date[0]) ||
        $data['date_of_birth'] > date('Y-m-d')){

            $errors['date_of_birth'] = 'La date de naissance est invalide.';
        }

        // Vérification de la province et de la ville

        $province = new Province;
        $city = new City;

        if(!isset($errors['province_id'])){
            if(!$province->selectId($data['province_id'])){
                $errors['province_id'] = 'La province est invalide.';
            }
        }

        if(!isset($errors['city_id'])){

            $selectedCity = $city->selectId($data['city_id']);

            if(!$selectedCity){
                $errors['city_id'] = 'La ville est invalide.';
            }elseif($selectedCity['province_id'] != $data['province_id']){
                $errors['city_id'] = 'La ville ne correspond pas à la province sélectionnée.';
            }
        }

        // Modification du profil

        if(empty($errors)){

            if($user->updateProfile($data, $id)){

                $_SESSION['user_name'] = $data['first_name'];

                return View::redirect('account');

            }else{
                $errors['update'] = 'Impossible de modifier le profil.';
            }
        }

        // Réaffichage du formulaire en cas d'erreur

        $provinces = $province->select('name');
        $cities = $city->select('name');

        $formData = array_intersect_key($data, array_fill_keys($fields, ''));

        return View::render('user/edit', [
            'errors' => $errors,
            'user' => $formData,
            'provinces' => $provinces,
            'cities' => $cities
        ]);
    }

    public function editPassword(){

        Auth::session();

        return View::render('user/password');
    }

    public function updatePassword(array $data){

        Auth::session();

        $fields = [
            'old_password',
            'new_password',
            'password_confirmation'
        ];

        foreach($fields as $field){
            if(!isset($data[$field]) || !is_string($data[$field])){
                $data[$field] = '';
            }
        }

        $id = $_SESSION['user_id'];

        $user = new User;
        $currentUser = $user->selectId($id);

        if(!$currentUser){
            echo 'Utilisateur introuvable.';
            return;
        }

        $val = new Validator;

        $val->field('old_password', $data['old_password'], 'Mot de passe actuel')
            ->required();

        $val->field('new_password', $data['new_password'], 'Nouveau mot de passe')
            ->required()->min(8)->max(20);

        $val->field('password_confirmation', $data['password_confirmation'], 'Confirmation du mot de passe')
            ->required();

        $errors = $val->getErrors() ?? [];

        // Vérification du mot de passe actuel

        if(!password_verify($data['old_password'], $currentUser['password_hash'])){
            $errors['old_password'] = 'Le mot de passe actuel est incorrect.';
        }

        // Vérification du nouveau mot de passe

        if(!preg_match('/[A-Z]/', $data['new_password']) ||
        !preg_match('/[0-9]/', $data['new_password'])){

            $errors['new_password'] = 'Le mot de passe doit contenir une majuscule et un chiffre.';
        }

        // Confirmation du mot de passe

        if($data['new_password'] != $data['password_confirmation']){
            $errors['password_confirmation'] = 'Les mots de passe ne correspondent pas.';
        }

        // Modification du mot de passe

        if(empty($errors)){

            $password = [
                'password_hash' => $user->hashPassword($data['new_password'])
            ];

            if($user->update($password, $id)){

                session_regenerate_id(true);

                return View::redirect('account');

            }else{
                $errors['update'] = 'Impossible de modifier le mot de passe.';
            }
        }

        return View::render('user/password', [
            'errors' => $errors
        ]);
    }

    public function confirmDelete(){

        Auth::session();

        return View::render('user/delete');
    }

        public function delete(array $data){

        Auth::session();

        $id = $_SESSION['user_id'];

        $user = new User;
        $currentUser = $user->selectId($id);

        if(!$currentUser){
            echo 'Utilisateur introuvable.';
            return;
        }

        if(!isset($data['password']) ||
        !is_string($data['password']) ||
        !password_verify($data['password'], $currentUser['password_hash'])){

            $errors['password'] = 'Le mot de passe est incorrect.';

            return View::render('user/delete', [
                'errors' => $errors
            ]);
        }

        $delete = $user->deleteAccount($id);

        if($delete === true){

            $_SESSION = [];
            session_destroy();

            return View::redirect('');

        }else{

            $errors['message'] = $delete;

            return View::render('user/delete', [
                'errors' => $errors
            ]);
        }
    }
}