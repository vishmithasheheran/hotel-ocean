<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/Database.php';
require_once '../dao/ReservationDAO.php';

$method = $_SERVER['REQUEST_METHOD'];
$reservationDAO = new ReservationDAO();

if ($method === 'POST') {
    // Add New Reservation
    $data = json_decode(file_get_contents("php://input"));

    if (
        !empty($data->reservation_no) &&
        !empty($data->guest_name) &&
        !empty($data->address) &&
        !empty($data->contact_number) &&
        !empty($data->room_type_id) &&
        !empty($data->check_in_date) &&
        !empty($data->check_out_date)
    ) {
        // Validation: Unique Reservation No
        if ($reservationDAO->isReservationNoExists($data->reservation_no)) {
            http_response_code(400);
            echo json_encode(array("message" => "Reservation number already exists."));
            exit();
        }

        // Validation: Phone format (simple check for digits max 20)
        if (!preg_match("/^[0-9+\-\s()]{7,20}$/", $data->contact_number)) {
            http_response_code(400);
            echo json_encode(array("message" => "Invalid phone format."));
            exit();
        }

        // Validation: check_out > check_in
        $checkIn = strtotime($data->check_in_date);
        $checkOut = strtotime($data->check_out_date);
        $now = strtotime(date('Y-m-d'));

        if ($checkIn < $now) {
            http_response_code(400);
            echo json_encode(array("message" => "Check-in date cannot be in the past."));
            exit();
        }

        if ($checkOut <= $checkIn) {
            http_response_code(400);
            echo json_encode(array("message" => "Check-out date must be after check-in date."));
            exit();
        }

        if ($reservationDAO->createReservation($data)) {
            http_response_code(201);
            echo json_encode(array("message" => "Reservation created successfully.", "reservation_no" => $data->reservation_no));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Unable to create reservation."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Unable to create reservation. Data is incomplete."));
    }
} elseif ($method === 'GET') {
    // View Reservation
    if (isset($_GET['no'])) {
        $reservation = $reservationDAO->getReservationByNo($_GET['no']);

        if ($reservation) {
            http_response_code(200);
            echo json_encode($reservation);
        } else {
            http_response_code(404);
            echo json_encode(array("message" => "Reservation not found."));
        }
    } else {
        http_response_code(400);
        echo json_encode(array("message" => "Reservation number is required."));
    }
} else {
    http_response_code(405);
    echo json_encode(array("message" => "Method not allowed."));
}
?>