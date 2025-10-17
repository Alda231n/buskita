<?php
// models/Booking.php (v2)
class Booking {
    private $pdo;
    public function __construct($pdo){ $this->pdo = $pdo; }

    private function generatePaymentCode() {
        // simple unique code: INV + timestamp + random 3 digits
        return 'INV-' . date('YmdHis') . rand(100,999);
    }

    public function create($user_id, $bus_id, $seat_number, $passenger_name, $phone){
        $payment_code = $this->generatePaymentCode();
        $sql = "INSERT INTO bookings (user_id,bus_id,seat_number,passenger_name,phone,status,payment_code,payment_status)
                VALUES (:uid,:bid,:seat,:pname,:phone,'pending',:pcode,'pending')";
        $stmt = $this->pdo->prepare($sql);
        $ok = $stmt->execute([
            ':uid'=>$user_id, ':bid'=>$bus_id, ':seat'=>$seat_number,
            ':pname'=>$passenger_name, ':phone'=>$phone, ':pcode'=>$payment_code
        ]);
        if($ok){
            // return payment code so caller can redirect to payment page
            return $payment_code;
        }
        return false;
    }

    public function getByUser($user_id){
        $sql = "SELECT b.*, bus.name AS bus_name, bus.route_from, bus.route_to
                FROM bookings b JOIN buses bus ON b.bus_id = bus.id
                WHERE b.user_id = :uid ORDER BY b.created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':uid'=>$user_id]);
        return $stmt->fetchAll();
    }

    public function find($id){
        $stmt = $this->pdo->prepare("SELECT * FROM bookings WHERE id=:id LIMIT 1");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch();
    }

    public function findByCode($code){
        $stmt = $this->pdo->prepare("SELECT * FROM bookings WHERE payment_code=:code LIMIT 1");
        $stmt->execute([':code'=>$code]);
        return $stmt->fetch();
    }

    public function update($id, $seat_number, $passenger_name, $phone, $status){
        $sql = "UPDATE bookings SET seat_number=:seat, passenger_name=:pname, phone=:phone, status=:status, updated_at=NOW() WHERE id=:id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':seat'=>$seat_number, ':pname'=>$passenger_name, ':phone'=>$phone,
            ':status'=>$status, ':id'=>$id
        ]);
    }

    public function updatePaymentStatusByCode($code, $payment_status){
        $sql = "UPDATE bookings SET payment_status=:pstatus, status = CASE WHEN :pstatus = 'success' THEN 'confirmed' ELSE status END, updated_at=NOW() WHERE payment_code=:code";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':pstatus'=>$payment_status, ':code'=>$code]);
    }

    public function delete($id){
        $stmt = $this->pdo->prepare("DELETE FROM bookings WHERE id=:id");
        return $stmt->execute([':id'=>$id]);
    }
}
