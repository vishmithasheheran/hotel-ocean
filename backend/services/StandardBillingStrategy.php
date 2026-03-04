<?php
require_once 'BillingStrategy.php';

class StandardBillingStrategy implements BillingStrategy
{
    public function calculateBill($checkInDate, $checkOutDate, $ratePerNight)
    {
        $checkIn = new DateTime($checkInDate);
        $checkOut = new DateTime($checkOutDate);

        // Calculate difference in days (nights)
        $interval = $checkIn->diff($checkOut);
        $nights = $interval->days;

        // If same day checkout, charge at least 1 night or 0 depending on resort policy.
        // Assuming min 1 night
        if ($nights == 0) {
            $nights = 1;
        }

        $total = $nights * $ratePerNight;

        return array(
            'nights' => $nights,
            'rate_per_night' => $ratePerNight,
            'total_amount' => $total
        );
    }
}
?>