<?php
class PaymentMethodsRepository
{
    public static function getAll($connection)
    {
        return mysqli_fetch_all(
            mysqli_query($connection, "SELECT id, name, img FROM payment_method ORDER BY id"),
            MYSQLI_ASSOC
        );
    }
}
