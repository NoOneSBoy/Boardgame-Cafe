<?php
class GamesRepository
{
    public static function getForBooking($connection)
    {
        $sql = "SELECT g.id, g.title, g.img, g.price, g.theme_id, g.vibe_id,
                       t.NAME AS theme, v.NAME AS vibe
                FROM games g
                LEFT JOIN theme t ON t.id = g.theme_id
                LEFT JOIN vibes v ON v.id = g.vibe_id
                ORDER BY g.title";
        return mysqli_fetch_all(mysqli_query($connection, $sql), MYSQLI_ASSOC);
    }

    public static function getFeatured($connection)
    {
        return mysqli_fetch_all(mysqli_query($connection, "SELECT title, img FROM games LIMIT 8"), MYSQLI_ASSOC);
    }

    public static function getCatalog($connection, $searchQuery = '', $vibeId = 0, $themeId = 0)
    {
        $where = [];
        $parameterTypes = '';
        $parameters = [];

        if ($searchQuery !== '') {
            $where[] = "(g.title LIKE ? OR g.description LIKE ?)";
            $searchTerm = '%' . addcslashes($searchQuery, '\\%_') . '%';
            $parameterTypes .= 'ss';
            $parameters[] = $searchTerm;
            $parameters[] = $searchTerm;
        }

        if ($vibeId > 0) {
            $where[] = "g.vibe_id = ?";
            $parameterTypes .= 'i';
            $parameters[] = $vibeId;
        }

        if ($themeId > 0) {
            $where[] = "g.theme_id = ?";
            $parameterTypes .= 'i';
            $parameters[] = $themeId;
        }

        $sql = "SELECT g.id, g.title, g.img, g.price, g.description,
                       g.min_player, g.max_player, g.duration_minutes,
                       t.NAME AS theme, v.NAME AS vibe
                FROM games g
                LEFT JOIN theme t ON t.id = g.theme_id
                LEFT JOIN vibes v ON v.id = g.vibe_id"
            . ($where ? " WHERE " . implode(' AND ', $where) : "")
            . " ORDER BY g.title";

        $statement = mysqli_prepare($connection, $sql);

        if ($parameters) {
            mysqli_stmt_bind_param($statement, $parameterTypes, ...$parameters);
        }

        mysqli_stmt_execute($statement);

        return mysqli_fetch_all(mysqli_stmt_get_result($statement), MYSQLI_ASSOC);
    }
}