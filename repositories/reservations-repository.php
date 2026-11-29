<?php
class ReservationsRepository
{
    public static function getScheduleForTable($connection, $tableId)
    {
        $statement = mysqli_prepare(
            $connection,
            "SELECT reservation_date, start_time, end_time, guest_count
             FROM reservations WHERE table_id = ? ORDER BY reservation_date, start_time"
        );
        mysqli_stmt_bind_param($statement, "i", $tableId);
        mysqli_stmt_execute($statement);
        return mysqli_stmt_get_result($statement);
    }

    public static function hasConflict($connection, $tableId, $date, $startTime, $endTime)
    {
        $statement = mysqli_prepare(
            $connection,
            "SELECT COUNT(*) AS conflict_count FROM reservations
             WHERE table_id = ? AND reservation_date = ?
             AND start_time < ? AND end_time > ?"
        );
        mysqli_stmt_bind_param($statement, "isss", $tableId, $date, $endTime, $startTime);
        mysqli_stmt_execute($statement);
        $result = mysqli_fetch_assoc(mysqli_stmt_get_result($statement));
        return (int) $result['conflict_count'] > 0;
    }

    public static function create($connection, $userId, $tableId, $date, $startTime, $endTime, $guestCount, $total)
    {
        $statement = mysqli_prepare(
            $connection,
            "INSERT INTO reservations
             (user_id, table_id, reservation_date, start_time, end_time, guest_count, created_at, total)
             VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)"
        );
        mysqli_stmt_bind_param($statement, "iisssii", $userId, $tableId, $date, $startTime, $endTime, $guestCount, $total);
        mysqli_stmt_execute($statement);
        return mysqli_insert_id($connection);
    }

    public static function findForPayment($connection, $reservationId, $userId)
    {
        $statement = mysqli_prepare(
            $connection,
            "SELECT r.*, t.table_number, t.img, t.price, t.max_capacity, t.location, u.names
             FROM reservations r
             JOIN tables t ON t.id = r.table_id
             JOIN users u ON u.id = r.user_id
             WHERE r.id = ? AND r.user_id = ?"
        );
        mysqli_stmt_bind_param($statement, "ii", $reservationId, $userId);
        mysqli_stmt_execute($statement);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($statement));
    }
}