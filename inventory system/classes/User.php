<?php
class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function all()
    {
        return $this->db->query(
            'SELECT users.id, users.full_name, users.email, roles.name AS role_name, users.status, users.created_at
             FROM users
             JOIN roles ON roles.id = users.role_id
             ORDER BY users.id DESC'
        )->fetchAll();
    }

    public function roles()
    {
        return $this->db->query('SELECT * FROM roles ORDER BY name')->fetchAll();
    }

    public function create($fullName, $email, $password, $roleId, $status)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (full_name, email, password, role_id, status) VALUES (?, ?, ?, ?, ?)'
        );

        return $stmt->execute([
            trim($fullName),
            trim($email),
            password_hash($password, PASSWORD_DEFAULT),
            (int)$roleId,
            $status,
        ]);
    }

    public function deactivate($id)
    {
        $stmt = $this->db->prepare('UPDATE users SET status = "inactive" WHERE id = ?');
        return $stmt->execute([(int)$id]);
    }
}
?>
