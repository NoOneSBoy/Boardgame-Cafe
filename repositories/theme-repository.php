<?php
class ThemeRepository
{
    public static function getAll($connection)
    {
        $sql = "SELECT id, NAME AS name FROM theme ORDER BY NAME";
        return mysqli_fetch_all(mysqli_query($connection, $sql), MYSQLI_ASSOC);
    }
}
