<?php
class AuthController
{
    private $conn;
    public $error = "";

    public function __construct()
    {
        require_once "../src/Models/Database.php";
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function register($username, $password)
    {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO users (username, password) VALUES (:username, :password)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["username" => $username, "password" => $hashed]);
        echo "Registration successful!";
        $this->error = "Invalid credentials.";
    }

    public function login($username, $password)
    {
        $sql = "SELECT * FROM users WHERE username = :username";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["username" => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            echo "Login successful!";
        } else {
            echo "Invalid username or password.";
        }

        if ($user && password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];
            
            header("Location: /SHARING-IDEAS/public/dashboard.php");
            exit;
        }

        $this->error = "Invalid credentials.";
    }
}
