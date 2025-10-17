<?php
// models/Bus.php
class Bus {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }

    public function all(){
        $stmt = $this->pdo->query("SELECT * FROM buses ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function find($id){
        $stmt = $this->pdo->prepare("SELECT * FROM buses WHERE id=:id LIMIT 1");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch();
    }
}
