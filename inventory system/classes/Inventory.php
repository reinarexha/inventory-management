<?php
class Inventory
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function updateStock($productId, $newQuantity, $userId, $note)
    {
        $productStmt = $this->db->prepare('SELECT quantity FROM products WHERE id = ?');
        $productStmt->execute([(int)$productId]);
        $product = $productStmt->fetch();

        if (!$product) {
            return false;
        }

        $oldQuantity = (int)$product['quantity'];
        $quantityChange = (int)$newQuantity - $oldQuantity;

        $this->db->beginTransaction();

        try {
            $update = $this->db->prepare('UPDATE products SET quantity = ? WHERE id = ?');
            $update->execute([(int)$newQuantity, (int)$productId]);

            $log = $this->db->prepare(
                'INSERT INTO inventory_logs (product_id, user_id, old_quantity, new_quantity, quantity_change, note)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $log->execute([(int)$productId, (int)$userId, $oldQuantity, (int)$newQuantity, $quantityChange, trim($note)]);

            $activity = $this->db->prepare('INSERT INTO activity_logs (user_id, action) VALUES (?, ?)');
            $activity->execute([(int)$userId, 'Updated product #' . (int)$productId . ' stock']);

            $this->db->commit();
            return true;
        } catch (Exception $exception) {
            $this->db->rollBack();
            return false;
        }
    }

    public function logs()
    {
        return $this->db->query(
            'SELECT inventory_logs.*, products.name AS product_name, users.full_name
             FROM inventory_logs
             JOIN products ON products.id = inventory_logs.product_id
             LEFT JOIN users ON users.id = inventory_logs.user_id
             ORDER BY inventory_logs.created_at DESC
             LIMIT 50'
        )->fetchAll();
    }
}
?>
