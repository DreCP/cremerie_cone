<?php
namespace App\Controllers;

use App\Models\User;
use App\Providers\View;
use App\Providers\Validator;

class AuthController{

  public function create(){
    return View::render('auth/create');
  }

  public function store(array $data){

    $val = new Validator;

    $val->field('email', $data['email'] ?? '', 'Courriel')
      ->max(255)->required()->email();

    $val->field('password', $data['password'] ?? '', 'Mot de passe')
      ->required()->max(20)->min(8);

      if($val->isSuccess()){

        $user = new User;

        if($user->checkUser($data['email'], $data['password'])){
          return View::redirect('');
        }else{
          $errors['message'] = "Courriel ou mot de passe incorrect.";

          unset($data['password']);

          return View::render('auth/create', [
              'errors' => $errors,
              'user' => $data
          ]);
        }

    }else{

      $errors = $val->getErrors();

      unset($data['password']);

      return View::render('auth/create', [
          'errors' => $errors,
          'user' => $data
      ]);
    }
  }

  public function delete(){
    $_SESSION = [];
    session_destroy();

    return View::redirect('login');
  }
}