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

        if($user && $user['is_active'] == 1){
            if(password_verify($password, $user['password_hash'])){
                session_regenerate_id();

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'];
                $_SESSION['user_privilege'] = $user['role'];
                $_SESSION['fingerPrint'] = md5($_SERVER['HTTP_USER_AGENT'].$_SERVER['REMOTE_ADDR']);

                return true;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    public function register(array $data){

        try{

            $this->beginTransaction();

            $user_id = $this->insert($data);

            if(!$user_id){
                $this->rollBack();
                return false;
            }

            $sql = "INSERT INTO customer_profiles
                    (user_id, phone, address, date_of_birth, city_id, postal_code)
                    VALUES
                    (:user_id, :phone, :address, :date_of_birth, :city_id, :postal_code)";

            $stmt = $this->prepare($sql);

            $stmt->bindValue(':user_id', $user_id);
            $stmt->bindValue(':phone', $data['phone']);
            $stmt->bindValue(':address', $data['address']);
            $stmt->bindValue(':date_of_birth', $data['date_of_birth']);
            $stmt->bindValue(':city_id', $data['city_id']);
            $stmt->bindValue(':postal_code', $data['postal_code']);

            if($stmt->execute()){
                $this->commit();
                return true;
            }else{
                $this->rollBack();
                return false;
            }

        }catch(\PDOException $e){

            if($this->inTransaction()){
                $this->rollBack();
            }

            return false;
        }
    }

    public function updateProfile(array $data, $id){

        try{

            $this->beginTransaction();

            $userData = [
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email']
            ];

            if(!$this->update($userData, $id)){
                $this->rollBack();
                return false;
            }

            $sql = "UPDATE customer_profiles SET
                    phone = :phone,
                    address = :address,
                    date_of_birth = :date_of_birth,
                    city_id = :city_id,
                    postal_code = :postal_code
                    WHERE user_id = :user_id";

            $stmt = $this->prepare($sql);

            $stmt->bindValue(':phone', $data['phone']);
            $stmt->bindValue(':address', $data['address']);
            $stmt->bindValue(':date_of_birth', $data['date_of_birth']);
            $stmt->bindValue(':city_id', $data['city_id']);
            $stmt->bindValue(':postal_code', $data['postal_code']);
            $stmt->bindValue(':user_id', $id);

            if($stmt->execute()){
                $this->commit();
                return true;
            }else{
                $this->rollBack();
                return false;
            }

        }catch(\PDOException $e){

            if($this->inTransaction()){
                $this->rollBack();
            }

            return false;
        }
    }

    public function deleteAccount($id){

        try{

            $this->beginTransaction();

            $user = $this->selectId($id);

            if(!$user || $user['is_active'] == 0){
                $this->rollBack();
                return 'Utilisateur introuvable.';
            }

            // Vérification des administrateurs

            if($user['role'] == 'admin'){

                $sql = "SELECT id FROM users
                        WHERE role = 'admin' AND is_active = 1";

                $stmt = $this->query($sql);

                if(count($stmt->fetchAll()) <= 1){
                    $this->rollBack();
                    return 'Impossible de supprimer le dernier administrateur.';
                }
            }

            // Désactivation des produits

            $sql = "UPDATE products SET is_active = 0
                    WHERE shop_id IN (
                        SELECT id FROM shops WHERE owner_id = :id
                    )";

            $stmt = $this->prepare($sql);
            $stmt->bindValue(':id', $id);

            if(!$stmt->execute()){
                $this->rollBack();
                return 'Impossible de désactiver les produits.';
            }

            // Désactivation des crèmeries

            $sql = "UPDATE shops SET is_active = 0
                    WHERE owner_id = :id";

            $stmt = $this->prepare($sql);
            $stmt->bindValue(':id', $id);

            if(!$stmt->execute()){
                $this->rollBack();
                return 'Impossible de désactiver les crèmeries.';
            }

            // Suppression des données associées

            $tables = ['favorites', 'reviews', 'customer_profiles'];

            foreach($tables as $table){

                $sql = "DELETE FROM $table WHERE user_id = :id";

                $stmt = $this->prepare($sql);
                $stmt->bindValue(':id', $id);

                if(!$stmt->execute()){
                    $this->rollBack();
                    return 'Impossible de supprimer le compte.';
                }
            }

            // Désactivation et anonymisation du compte

            $sql = "UPDATE users SET
                    is_active = 0,
                    first_name = 'Compte',
                    last_name = 'supprimé',
                    email = :email,
                    password_hash = ''
                    WHERE id = :id";

            $stmt = $this->prepare($sql);
            $stmt->bindValue(':email', 'deleted_'.$id);
            $stmt->bindValue(':id', $id);

            if($stmt->execute()){
                $this->commit();
                return true;
            }else{
                $this->rollBack();
                return 'Impossible de supprimer le compte.';
            }

        }catch(\PDOException $e){

            if($this->inTransaction()){
                $this->rollBack();
            }

            return 'Impossible de supprimer le compte.';
        }
    }
}