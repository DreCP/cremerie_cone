<?php
namespace App\Controllers;

use App\Models\Shop;
use App\Models\City;
use App\Models\Province;
use App\Providers\View;
use App\Providers\Validator;
use App\Providers\Auth;
use App\Models\User;
use App\Models\Product;
use App\Models\Favorite;
use App\Models\Review;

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

    if(empty($_POST) && empty($_FILES) &&
      !empty($_SERVER['CONTENT_LENGTH'])){

        $errors['upload'] = 'La taille totale des fichiers est trop importante.';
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

        if($file['error'] == UPLOAD_ERR_INI_SIZE ||
          $file['error'] == UPLOAD_ERR_FORM_SIZE){

            $errors['image'.$i] = 'L’image '.$i.' ne doit pas dépasser 2 Mo.';
            break;
        }

        if($file['error'] !== UPLOAD_ERR_OK){

            $errors['image'.$i] = 'Impossible de téléverser l’image.';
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

    // Réaffichage du formulaire en cas d'erreur

    return View::render('shop/create', [
      'errors' => $errors,
      'provinces' => $province->select('name'),
      'cities' => $city->select('name'),
      'shop' => $data
    ]);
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

  public function edit($data = []){

    Auth::session();

    if($_SESSION['user_privilege'] != 'proprietaire' &&
       $_SESSION['user_privilege'] != 'admin'){

        return View::redirect('');
    }

    if(!isset($data['id'])){
        return View::redirect('shops/owned');
    }

    $shop = new Shop;
    $currentShop = $shop->selectId($data['id']);

    if(!$currentShop || $currentShop['is_active'] == 0){
      return View::redirect('shops/owned');
    }

    // Vérification du propriétaire

    if($currentShop['owner_id'] != $_SESSION['user_id'] &&
       $_SESSION['user_privilege'] != 'admin'){

        return View::redirect('shops/owned');
    }

    // Récupération des provinces et des villes

    $province = new Province;
    $provinces = $province->select('name');

    $city = new City;
    $cities = $city->select('name');

    $selectedCity = $city->selectId($currentShop['city_id']);

    $currentShop['province_id'] = $selectedCity['province_id'];

    // Récupération des images

    $images = $shop->selectImages($currentShop['id']);

    foreach($images as $image){

      $field = 'image'.$image['position'].'_url';

      $currentShop[$field] = $image['image_url'];
    }

    return View::render('shop/edit', [
        'shop' => $currentShop,
        'provinces' => $provinces,
        'cities' => $cities
    ]);
  }

    public function show($data = [], $error = null){

    if(!isset($data['id']) || !is_scalar($data['id'])){
        return View::redirect('');
    }

    $shop = new Shop;
    $currentShop = $shop->selectId($data['id']);

    if(!$currentShop || $currentShop['is_active'] == 0){
        return View::redirect('');
    }

    $city = new City;
    $currentCity = $city->selectId($currentShop['city_id']);

    $province = new Province;
    $currentProvince = $province->selectId($currentCity['province_id']);

    $images = $shop->selectImages($currentShop['id']);

    $product = new Product;
    $products = $product->selectByShop($currentShop['id']);

    // Est-ce que la crèmerie est déjà dans les favoris ?
    $isFavorite = false;

    if(isset($_SESSION['user_id'])){
      $favorite = new Favorite;
      $isFavorite = $favorite->isFavorite($_SESSION['user_id'], $currentShop['id']);
    }

    // Récupération des avis et de la note moyenne

    $review = new Review;

    $reviews = $review->selectByShop($currentShop['id']);
    $reviewAverage = $review->selectAverage($currentShop['id']);

    $hasReviewed = false;

    if(isset($_SESSION['user_id'])){
        $hasReviewed = $review->hasReviewed(
            $_SESSION['user_id'],
            $currentShop['id']
        );
    }

    $reviewError = $_SESSION['review_error'] ?? '';
    unset($_SESSION['review_error']);

    return View::render('shop/show', [
      'shop' => $currentShop,
      'city' => $currentCity,
      'province' => $currentProvince,
      'images' => $images,
      'products' => $products,
      'error' => $error,
      'isFavorite' => $isFavorite,
      'reviews' => $reviews,
      'reviewAverage' => $reviewAverage,
      'hasReviewed' => $hasReviewed,
      'reviewError' => $reviewError
    ]);
  }

  public function update(array $data, $get = []){

    Auth::session();

    if($_SESSION['user_privilege'] != 'proprietaire' &&
       $_SESSION['user_privilege'] != 'admin'){

        return View::redirect('');
    }

    if(!isset($get['id']) || !is_scalar($get['id'])){
        return View::redirect('');
    }

    $shop = new Shop;
    $currentShop = $shop->selectId($get['id']);

    if(!$currentShop || $currentShop['is_active'] == 0){
        return View::redirect('');
    }

    // Vérification du propriétaire

    if($currentShop['owner_id'] != $_SESSION['user_id'] &&
       $_SESSION['user_privilege'] != 'admin'){

        return View::redirect('');
    }

    // Récupération des champs autorisés

    $fields = [
        'name', 'description', 'address',
        'postal_code', 'province_id', 'city_id'
    ];

    $form = [];

    foreach($fields as $field){

        if(isset($data[$field]) && is_string($data[$field])){
            $form[$field] = trim($data[$field]);
        }else{
            $form[$field] = '';
        }
    }

    $form['delete_image2'] = isset($data['delete_image2']);
    $form['delete_image3'] = isset($data['delete_image3']);

    $data = $form;

    // Validation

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

    if(empty($_POST) && empty($_FILES) &&
      !empty($_SERVER['CONTENT_LENGTH'])){

        $errors['upload'] = 'La taille totale des fichiers est trop importante.';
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

    // Téléversement des nouvelles images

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

          if(!$file || $file['error'] == UPLOAD_ERR_NO_FILE){
              continue;
          }

          if($file['error'] == UPLOAD_ERR_INI_SIZE ||
            $file['error'] == UPLOAD_ERR_FORM_SIZE){

              $errors['image'.$i] = 'L’image '.$i.' ne doit pas dépasser 2 Mo.';
              break;
          }

          if($file['error'] !== UPLOAD_ERR_OK){

              $errors['image'.$i] = 'Impossible de téléverser l’image.';
              break;
          }

          if($file['size'] > 2 * 1024 * 1024){

              $errors['image'.$i] = 'L’image ne doit pas dépasser 2 Mo.';
              break;
          }

          $finfo = new \finfo(FILEINFO_MIME_TYPE);
          $type = $finfo->file($file['tmp_name']);

          if(!isset($formats[$type])){

              $errors['image'.$i] = 'Le format de l’image est invalide.';
              break;
          }

          $name = bin2hex(random_bytes(16)).'.'.$formats[$type];

          if(move_uploaded_file($file['tmp_name'], $folder.$name)){

              $data['image'.$i.'_url'] = 'images/shops/'.$name;
              $uploadedImages[] = $folder.$name;

          }else{

              $errors['image'.$i] = 'Impossible d’enregistrer l’image.';
              break;
          }
      }

      // Modification de la crèmerie

      if(empty($errors)){

        if($shop->updateShop($data, $currentShop['id'])){

            return View::redirect('shops/show?id='.$currentShop['id']);

        }else{

            $errors['update'] = 'Impossible de modifier la crèmerie.';
        }
      }

      // Suppression des nouveaux fichiers en cas d'erreur

      foreach($uploadedImages as $image){
          unlink($image);
      }
    }

    // Réaffichage du formulaire en cas d'erreur

    $data['id'] = $currentShop['id'];

    for($i = 1; $i <= 3; $i++){
      $data['image'.$i.'_url'] = '';
    }

    $images = $shop->selectImages($currentShop['id']);

    foreach($images as $image){

      $field = 'image'.$image['position'].'_url';
      $data[$field] = $image['image_url'];
    }

    return View::render('shop/edit', [
        'errors' => $errors,
        'shop' => $data,
        'provinces' => $province->select('name'),
        'cities' => $city->select('name')
    ]);
  }

  public function delete(array $data, $get = []){

    Auth::session();

    if(!isset($get['id']) || !is_scalar($get['id'])){
        return View::redirect('');
    }

    $shop = new Shop;
    $currentShop = $shop->selectId($get['id']);

    if(!$currentShop || $currentShop['is_active'] == 0){
        return View::redirect('');
    }

    // Vérification du propriétaire

    if($_SESSION['user_privilege'] != 'proprietaire' ||
       $currentShop['owner_id'] != $_SESSION['user_id']){

        return View::redirect('');
    }

    // Vérification du mot de passe

    $user = new User;
    $currentUser = $user->selectId($_SESSION['user_id']);

    if(!isset($data['password']) ||
       !is_string($data['password']) ||
       !password_verify($data['password'], $currentUser['password_hash'])){

      $errors['password'] = 'Le mot de passe est incorrect.';

      return View::render('shop/delete', [
          'shop' => $currentShop,
          'errors' => $errors
      ]);
    }

    // Désactivation de la crèmerie

    if($shop->deactivateShop($currentShop['id'])){

      return View::redirect('shops/owned');

    }else{

      $errors['message'] = 'Impossible de supprimer la crèmerie.';

      return View::render('shop/delete', [
          'shop' => $currentShop,
          'errors' => $errors
      ]);
    }
  }

  public function confirmDelete($data = []){

    Auth::session();

    if(!isset($data['id']) || !is_scalar($data['id'])){
        return View::redirect('');
    }

    $shop = new Shop;
    $currentShop = $shop->selectId($data['id']);

    if(!$currentShop || $currentShop['is_active'] == 0){
        return View::redirect('');
    }

    if($_SESSION['user_privilege'] != 'proprietaire' ||
       $currentShop['owner_id'] != $_SESSION['user_id']){

        return View::redirect('');
    }

    return View::render('shop/delete', [
        'shop' => $currentShop
    ]);
  }
}