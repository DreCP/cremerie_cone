<?php
namespace App\Providers;

use App\Providers\View;
use App\Models\User;

class Auth{

  static public function session(){

    if(isset($_SESSION['fingerPrint'], $_SESSION['user_id']) &&
      $_SESSION['fingerPrint'] == md5($_SERVER['HTTP_USER_AGENT'].$_SERVER['REMOTE_ADDR'])){

      $user = new User;
      $currentUser = $user->selectId($_SESSION['user_id']);

      if($currentUser && $currentUser['is_active'] == 1){
        return true;
      }
    }

    $_SESSION = [];
    session_destroy();

    View::redirect('login');
    exit;
  }

  static public function privilege(string $role){

    Auth::session();

    if($_SESSION['user_privilege'] == $role){
      return true;
    }else{
      View::redirect('');
      exit;
    }
  }
}