<?php

require_once "Database.php";

class User extends DB
{
    // Register
    public function register($nama, $username, $password)
    {
        $password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (nama, username, password)
                  VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sss", $nama, $username, $password);

        return $stmt->execute();
    }

    // Login
    public function login($username, $password)
    {
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {

                return $user;

            }

        }

        return false;
    }
}