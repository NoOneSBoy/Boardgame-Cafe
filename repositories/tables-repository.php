<?php
class Tables
{
    public static function getById($connection, $tableId)
    {
        $statement = mysqli_prepare($connection, "SELECT * FROM tables WHERE id = ?");
        mysqli_stmt_bind_param($statement, "i", $tableId);
        mysqli_stmt_execute($statement);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($statement));
    }

    public static function getAllTables($connection)
    {
        $result = mysqli_query($connection, "SELECT DISTINCT max_capacity FROM tables ORDER BY max_capacity");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public static function getAllFloors($connection)
    {
        $result = mysqli_query($connection, "SELECT DISTINCT TRIM(location) AS floor_name FROM tables ORDER BY floor_name");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public static function getAllTableswithFilter($connection, $filterCapacity, $filterFloor, $filterStatus)
    {
        $where = [];
        $parameterTypes = '';
        $parameters = [];

        if ($filterCapacity > 0) {
            $where[] = "max_capacity = ?";
            $parameterTypes .= 'i';
            $parameters[] = $filterCapacity;
        }

        if ($filterFloor !== '') {
            $where[] = "TRIM(location) = ?";
            $parameterTypes .= 's';
            $parameters[] = $filterFloor;
        }

        if ($filterStatus === 'available') {
            $where[] = "TRIM(status) = 'Available'";
        } elseif ($filterStatus === 'unavailable') {
            $where[] = "(status IS NULL OR TRIM(status) <> 'Available')";
        }

        $sql = "SELECT * FROM tables";
        if ($where) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }
        $sql .= " ORDER BY table_number";

        $statement = mysqli_prepare($connection, $sql);
        if ($parameters) {
            mysqli_stmt_bind_param($statement, $parameterTypes, ...$parameters);
        }
        mysqli_stmt_execute($statement);
        return mysqli_stmt_get_result($statement);
    }
}