<?php
class Category
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function all()
    {
        return $this->db->query('SELECT * FROM categories ORDER BY name')->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM categories WHERE id = ?');
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public function create($name, $description)
    {
        $stmt = $this->db->prepare('INSERT INTO categories (name, description) VALUES (?, ?)');
        return $stmt->execute([trim($name), trim($description)]);
    }

    public function update($id, $name, $description)
    {
        $stmt = $this->db->prepare('UPDATE categories SET name = ?, description = ? WHERE id = ?');
        return $stmt->execute([trim($name), trim($description), (int)$id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = ?');
        return $stmt->execute([(int)$id]);
    }
}
?>
