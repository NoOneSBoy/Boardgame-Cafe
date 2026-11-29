<?php
class UserRepository
{
    public static function emailExists($connection, $email)
    {
        $statement = mysqli_prepare($connection, "SELECT id FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($statement, "s", $email);
        mysqli_stmt_execute($statement);
        return (bool) mysqli_fetch_assoc(mysqli_stmt_get_result($statement));
    }

    public static function findByEmail($connection, $email)
    {
        $statement = mysqli_prepare($connection, "SELECT id, names, email, passwords, roles FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($statement, "s", $email);
        mysqli_stmt_execute($statement);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($statement));
    }

    public static function create($connection, $name, $email, $passwordHash, $role)
    {
        $statement = mysqli_prepare($connection, "INSERT INTO users (names, email, passwords, roles) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($statement, "ssss", $name, $email, $passwordHash, $role);
        return mysqli_stmt_execute($statement);
    }

    public static function updatePassword($connection, $userId, $passwordHash)
    {
        $statement = mysqli_prepare($connection, "UPDATE users SET passwords = ? WHERE id = ?");
        mysqli_stmt_bind_param($statement, "si", $passwordHash, $userId);
        return mysqli_stmt_execute($statement);
    }
}
