<?php
class Product
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function all($search = '', $categoryId = '')
    {
        $sql = 'SELECT products.*, categories.name AS category_name
                FROM products
                JOIN categories ON categories.id = products.category_id
                WHERE products.name LIKE ?';
        $params = ['%' . trim($search) . '%'];

        if ($categoryId !== '') {
            $sql .= ' AND products.category_id = ?';
            $params[] = (int)$categoryId;
        }

        $sql .= ' ORDER BY products.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([(int)$id]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (name, category_id, price, quantity, min_stock_level)
             VALUES (?, ?, ?, ?, ?)'
        );
        return $stmt->execute([
            trim($data['name']),
            (int)$data['category_id'],
            (float)$data['price'],
            (int)$data['quantity'],
            (int)$data['min_stock_level'],
        ]);
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare(
            'UPDATE products
             SET name = ?, category_id = ?, price = ?, quantity = ?, min_stock_level = ?
             WHERE id = ?'
        );
        return $stmt->execute([
            trim($data['name']),
            (int)$data['category_id'],
            (float)$data['price'],
            (int)$data['quantity'],
            (int)$data['min_stock_level'],
            (int)$id,
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = ?');
        return $stmt->execute([(int)$id]);
    }

    public function count()
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM products')->fetchColumn();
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
}
?>
