<?php
class VibeRepository
{
    public static function getAll($connection)
    {
        $sql = "SELECT id, NAME AS name FROM vibes ORDER BY NAME";
        return mysqli_fetch_all(mysqli_query($connection, $sql), MYSQLI_ASSOC);
    }
}
