<?php
class PaymentsRepository
{
    public static function create($connection, $reservationId, $paymentMethodId, $amount)
    {
        $statement = mysqli_prepare(
            $connection,
            "INSERT INTO payments (reservation_id, payment_method_id, amount) VALUES (?, ?, ?)"
        );
        mysqli_stmt_bind_param($statement, "iii", $reservationId, $paymentMethodId, $amount);
        return mysqli_stmt_execute($statement);
    }
}
