<?php

namespace App\Providers;

use Twig\Loader\FilesystemLoader;
use Twig\Environment;

class View {
    static public function render(string $template, $data = []){
        $loader = new FilesystemLoader('views');
        $twig = new Environment($loader);
        $twig->addGlobal('asset', ASSET);
        $twig->addGlobal('base', BASE);
        $twig->addGlobal('session', $_SESSION);

        if(isset($_SESSION['fingerPrint']) and $_SESSION['fingerPrint'] == md5($_SERVER['HTTP_USER_AGENT'].$_SERVER['REMOTE_ADDR'])){
            $guest = false;
        }else{
            $guest = true;
        }

        $twig->addGlobal('guest', $guest);

        // Calcul du nombre de produits dans le panier

        $cartCount = 0;

        if(!$guest){

            $userId = $_SESSION['user_id'];

            if(isset($_SESSION['cart'][$userId])){

                foreach($_SESSION['cart'][$userId] as $quantity){

                    $cartCount += $quantity;
                }
            }
        }

        $twig->addGlobal('cartCount', $cartCount);

        echo $twig->render($template.".php", $data);
    }

    static public function redirect(string $url){
        header('location:'.BASE.'/'.$url);
    }
}
?>