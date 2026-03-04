<?php
interface BillingStrategy
{
    public function calculateBill($checkInDate, $checkOutDate, $ratePerNight);
}
?>