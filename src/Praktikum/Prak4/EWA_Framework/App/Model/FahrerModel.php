<?php

require_once 'App/Core/BaseModel.php';

/**
 * FahrerModel - Handles driver delivery operations
 */
class FahrerModel extends BaseModel
{
    /**
     * Get all orders that are ready for delivery (status >= 2)
     * Includes completed orders (status = 4) so they can be deleted
     *
     * @return array List of orders grouped by ordering_id
     */
    public function getDeliveryOrders(): array
{
    $query = "
        SELECT 
            o.ordering_id,
            o.address,
            oa.ordered_article_id,
            oa.status,
            a.name as article_name,
            a.price
        FROM ordering o
        JOIN ordered_article oa ON o.ordering_id = oa.ordering_id
        JOIN article a ON oa.article_id = a.article_id
        WHERE o.ordering_id IN (
            SELECT ordering_id
            FROM ordered_article
            GROUP BY ordering_id
            HAVING MIN(status) >= 2
        )
        ORDER BY o.ordering_time DESC, o.ordering_id
    ";

    $result = $this->db->query($query);

    if (!$result) {
        return [];
    }

    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orderId = $row['ordering_id'];
        if (!isset($orders[$orderId])) {
            $orders[$orderId] = [
                'ordering_id' => $orderId,
                'address' => $row['address'],
                'articles' => [],
                'total_price' => 0,
                'status' => $row['status']
            ];
        }

        $orders[$orderId]['articles'][] = $row['article_name'];
        $orders[$orderId]['total_price'] += (float)$row['price'];
        if ($row['status'] < $orders[$orderId]['status']) {
            $orders[$orderId]['status'] = $row['status'];
        }
    }

    return array_values($orders);
}


    /**
     * Update the status of all articles in an order
     *
     * @param int $orderingId The order ID
     * @param int $status New status (2=fertig, 3=unterwegs, 4=geliefert)
     * @return bool Success status
     */
    public function updateOrderStatus(int $orderingId, int $status): bool
{

    if ($status === 3 || $status === 4) {
        $check = $this->db->prepare("
            SELECT MIN(status) AS min_status
            FROM ordered_article
            WHERE ordering_id = ?
        ");
        $check->bind_param("i", $orderingId);
        $check->execute();
        $row = $check->get_result()->fetch_assoc();

        if (!$row || (int)$row['min_status'] < 2) {
            return false;
        }
    }

    $stmt = $this->db->prepare("
        UPDATE ordered_article
        SET status = ?
        WHERE ordering_id = ?
    ");
    $stmt->bind_param("ii", $status, $orderingId);

    return $stmt->execute();
}



    /**
     * Delete a completed order (status = 4)
     * Removes the order and all associated articles from the database
     *
     * @param int $orderingId The order ID to delete
     * @return bool Success status
     */
    public function deleteCompletedOrder(int $orderingId): bool
    {
        // First check if order is completed (status = 4)
        $checkStmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM ordered_article 
            WHERE ordering_id = ? AND status = 4
        ");
        $checkStmt->bind_param("i", $orderingId);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row['count'] == 0) {
            return false; // Order not completed, cannot delete
        }
        
        // Delete order (CASCADE will delete ordered_articles automatically)
        $stmt = $this->db->prepare("DELETE FROM ordering WHERE ordering_id = ?");
        $stmt->bind_param("i", $orderingId);
        
        return $stmt->execute();
    }
}
