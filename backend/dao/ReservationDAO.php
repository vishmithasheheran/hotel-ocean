<?php
class ReservationDAO
{
    private $conn;

    public function __construct()
    {
        $db = Database::getInstance();
        $this->conn = $db->getConnection();
    }

    public function createReservation($reservation)
    {
        $query = "INSERT INTO reservations (reservation_no, guest_name, address, contact_number, room_type_id, check_in_date, check_out_date) 
                  VALUES (:reservation_no, :guest_name, :address, :contact_number, :room_type_id, :check_in_date, :check_out_date)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":reservation_no", $reservation->reservation_no);
        $stmt->bindParam(":guest_name", $reservation->guest_name);
        $stmt->bindParam(":address", $reservation->address);
        $stmt->bindParam(":contact_number", $reservation->contact_number);
        $stmt->bindParam(":room_type_id", $reservation->room_type_id);
        $stmt->bindParam(":check_in_date", $reservation->check_in_date);
        $stmt->bindParam(":check_out_date", $reservation->check_out_date);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function getReservationByNo($reservation_no)
    {
        $query = "SELECT r.*, rt.name as room_type_name, rt.rate_per_night 
                  FROM reservations r
                  JOIN room_types rt ON r.room_type_id = rt.id
                  WHERE r.reservation_no = :reservation_no";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":reservation_no", $reservation_no);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function isReservationNoExists($reservation_no)
    {
        $query = "SELECT reservation_no FROM reservations WHERE reservation_no = :reservation_no";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":reservation_no", $reservation_no);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
?>