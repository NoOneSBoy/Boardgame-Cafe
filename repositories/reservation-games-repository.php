<?php
class ReservationGamesRepository
{
    public static function getForReservation($connection, $reservationId)
    {
        $statement = mysqli_prepare(
            $connection,
            "SELECT g.title, g.img, g.min_player, g.max_player, v.NAME AS vibe, rg.amount
             FROM reservation_games rg
             JOIN games g ON g.id = rg.game_id
             LEFT JOIN vibes v ON v.id = g.vibe_id
             WHERE rg.reservation_id = ?"
        );
        mysqli_stmt_bind_param($statement, "i", $reservationId);
        mysqli_stmt_execute($statement);
        return mysqli_fetch_all(mysqli_stmt_get_result($statement), MYSQLI_ASSOC);
    }

    public static function create($connection, $reservationId, $gameId, $amount)
    {
        $statement = mysqli_prepare(
            $connection,
            "INSERT INTO reservation_games (reservation_id, game_id, amount) VALUES (?, ?, ?)"
        );
        mysqli_stmt_bind_param($statement, "iii", $reservationId, $gameId, $amount);
        return mysqli_stmt_execute($statement);
    }
}