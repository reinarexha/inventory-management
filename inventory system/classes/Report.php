<?php
class Report
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function totalCategories()
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM categories')->fetchColumn();
    }

    public function recentActivity($limit = 8)
    {
        $stmt = $this->db->prepare(
            'SELECT activity_logs.*, users.full_name
             FROM activity_logs
             LEFT JOIN users ON users.id = activity_logs.user_id
             ORDER BY activity_logs.created_at DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function currentStock()
    {
        return $this->db->query(
            'SELECT products.*, categories.name AS category_name
             FROM products
             JOIN categories ON categories.id = products.category_id
             ORDER BY categories.name, products.name'
        )->fetchAll();
    }

    public function lowStock()
    {
        return $this->db->query(
            'SELECT products.*, categories.name AS category_name
             FROM products
             JOIN categories ON categories.id = products.category_id
             WHERE products.quantity <= products.min_stock_level
             ORDER BY products.quantity ASC'
        )->fetchAll();
    }

    public function stockByCategory()
    {
        return $this->db->query(
            'SELECT categories.name, COALESCE(SUM(products.quantity), 0) AS total_stock
             FROM categories
             LEFT JOIN products ON products.category_id = categories.id
             GROUP BY categories.id, categories.name
             ORDER BY categories.name'
        )->fetchAll();
    }
}
?>
