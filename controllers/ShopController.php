<?php
namespace App\Controllers;

use App\Models\Shop;
use App\Models\City;
use App\Models\Province;
use App\Providers\View;
use App\Providers\Validator;
use App\Providers\Auth;

class ShopController{

  public function create(){

    Auth::session();

    if($_SESSION['user_privilege'] != 'proprietaire' &&
      $_SESSION['user_privilege'] != 'admin'){

      return View::redirect('');
    }

    $province = new Province;
    $provinces = $province->select('name');

    $city = new City;
    $cities = $city->select('name');

    return View::render('shop/create', [
      'provinces' => $provinces,
      'cities' => $cities
    ]);
  }

  public function store(array $data){

    Auth::session();

    if($_SESSION['user_privilege'] != 'proprietaire' &&
       $_SESSION['user_privilege'] != 'admin'){

        return View::redirect('');
    }

    $fields = [
        'name', 'description', 'address',
        'postal_code', 'province_id', 'city_id'
    ];

    foreach($fields as $field){

      if(!isset($data[$field]) || !is_string($data[$field])){
        $data[$field] = '';
      }

      $data[$field] = trim($data[$field]);
    }

    $val = new Validator;

    $val->field('name', $data['name'], 'Nom')
        ->required()->min(2)->max(150);

    $val->field('description', $data['description'], 'Description')
        ->max(65535);

    $val->field('address', $data['address'], 'Adresse')
        ->required()->max(255);

    $val->field('postal_code', $data['postal_code'], 'Code postal')
        ->required()->max(10);

    $val->field('province_id', $data['province_id'], 'Province')
        ->required()->int();

    $val->field('city_id', $data['city_id'], 'Ville')
        ->required()->int();

    $errors = $val->getErrors() ?? [];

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

    // Enregistrement des images et de la crèmerie

    if(empty($errors)){

      $uploadedImages = [];

      $folder = __DIR__.'/../public/images/shops/';

      $formats = [
          'image/jpeg' => 'jpg',
          'image/png' => 'png',
          'image/webp' => 'webp'
      ];

      for($i = 1; $i <= 3; $i++){

        $data['image'.$i.'_url'] = '';

        $file = $_FILES['image'.$i] ?? null;

        // Vérification de la présence de l'image

        if(!$file || $file['error'] == UPLOAD_ERR_NO_FILE){

          if($i == 1){
            $errors['image1'] = 'La première image est obligatoire.';
            break;
          }

          continue;
        }

        // Vérification du téléchargement

        if($file['error'] !== UPLOAD_ERR_OK){
          $errors['image'.$i] = 'Impossible de télécharger l’image.';
          break;
        }

        // Vérification de la taille

        if($file['size'] > 2 * 1024 * 1024){
          $errors['image'.$i] = 'L’image ne doit pas dépasser 2 Mo.';
          break;
        }

        // Vérification du format

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $type = $finfo->file($file['tmp_name']);

        if(!isset($formats[$type])){
          $errors['image'.$i] = 'Le format de l’image est invalide.';
          break;
        }

        // Création d'un nom unique

        $name = bin2hex(random_bytes(16)).'.'.$formats[$type];

        // Enregistrement du fichier

        if(move_uploaded_file($file['tmp_name'], $folder.$name)){

          $data['image'.$i.'_url'] = 'images/shops/'.$name;
          $uploadedImages[] = $folder.$name;

        }else{

          $errors['image'.$i] = 'Impossible d’enregistrer l’image.';
          break;
        }
      }

      // Création de la crèmerie

      if(empty($errors)){

        $shop = new Shop;

        $data['owner_id'] = $_SESSION['user_id'];
        $data['is_active'] = 1;
        $data['latitude'] = null;
        $data['longitude'] = null;

        if($shop->registerShop($data)){
          return View::redirect('shops/owned');
        }else{
          $errors['registration'] = 'Impossible de créer la crèmerie.';
        }
      }

      // Suppression des fichiers en cas d'erreur

      foreach($uploadedImages as $image){
        unlink($image);
      }
    }
  }

  public function owned(){

    Auth::session();

    if($_SESSION['user_privilege'] != 'proprietaire' &&
       $_SESSION['user_privilege'] != 'admin'){

        return View::redirect('');
    }

    $shop = new Shop;
    $shops = $shop->selectOwned($_SESSION['user_id']);

    return View::render('shop/owned', [
      'shops' => $shops
    ]);
  }
}