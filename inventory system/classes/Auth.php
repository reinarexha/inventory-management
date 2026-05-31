<?php
class Auth
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function login($email, $password)
    {
        $stmt = $this->db->prepare(
            'SELECT users.*, roles.name AS role_name
             FROM users
             JOIN roles ON roles.id = users.role_id
             WHERE users.email = ? AND users.status = "active"
             LIMIT 1'
        );
        $stmt->execute([trim($email)]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            $_SESSION['user'] = $user;
            $this->logActivity($user['id'], 'User logged in');
            return true;
        }

        return false;
    }

    public function logout()
    {
        if (!empty($_SESSION['user']['id'])) {
            $this->logActivity($_SESSION['user']['id'], 'User logged out');
        }

        $_SESSION = [];
        session_destroy();
    }

    public function logActivity($userId, $action)
    {
        $stmt = $this->db->prepare('INSERT INTO activity_logs (user_id, action) VALUES (?, ?)');
        $stmt->execute([$userId, $action]);
    }
}
?>
