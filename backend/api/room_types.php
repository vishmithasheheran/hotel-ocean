<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

require_once '../config/Database.php';
require_once '../dao/RoomTypeDAO.php';

$roomTypeDAO = new RoomTypeDAO();
$roomTypes = $roomTypeDAO->getAllRoomTypes();

if ($roomTypes) {
    http_response_code(200);
    echo json_encode($roomTypes);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No room types found."));
}
?>