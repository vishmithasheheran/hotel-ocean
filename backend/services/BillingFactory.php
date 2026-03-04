<?php
require_once 'StandardBillingStrategy.php';

class BillingFactory
{
    public static function getBillingStrategy($type = 'STANDARD')
    {
        switch (strtoupper($type)) {
            case 'STANDARD':
                return new StandardBillingStrategy();
            // We can easily add SEASONAL, VIP, etc. here in the future.
            default:
                return new StandardBillingStrategy();
        }
    }
}
?>