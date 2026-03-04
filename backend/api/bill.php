<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

require_once '../config/Database.php';
require_once '../dao/ReservationDAO.php';
require_once '../services/BillingFactory.php';

if (isset($_GET['no'])) {
    $reservationDAO = new ReservationDAO();
    $reservation = $reservationDAO->getReservationByNo($_GET['no']);

    if ($reservation) {
        $billingStrategy = BillingFactory::getBillingStrategy('STANDARD');
        $billDetails = $billingStrategy->calculateBill(
            $reservation['check_in_date'],
            $reservation['check_out_date'],
            $reservation['rate_per_night']
        );

        http_response_code(200);

        $response = array(
            "reservation_no" => $reservation['reservation_no'],
            "guest_name" => $reservation['guest_name'],
            "room_type" => $reservation['room_type_name'],
            "check_in_date" => $reservation['check_in_date'],
            "check_out_date" => $reservation['check_out_date'],
            "billing" => $billDetails
        );
        echo json_encode($response);
    } else {
        http_response_code(404);
        echo json_encode(array("message" => "Reservation not found."));
    }
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Reservation number is required."));
}
?>