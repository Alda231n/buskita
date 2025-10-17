<?php
// models/User.php
class User {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }

    public function register($name, $email, $password){
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name,email,password) VALUES (:name,:email,:password)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':name'=>$name, ':email'=>$email, ':password'=>$hash]);
    }

    public function findByEmail($email){
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email=:email LIMIT 1");
        $stmt->execute([':email'=>$email]);
        return $stmt->fetch();
    }

    public function findById($id){
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id=:id LIMIT 1");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch();
    }

    public function login($email, $password){
        $u = $this->findByEmail($email);
        if($u && password_verify($password, $u['password'])) return $u;
        return false;
    }
}
