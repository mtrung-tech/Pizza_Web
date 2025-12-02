<?php

require_once 'App/Core/BaseModel.php';

/**
 * KundeModel - Handles customer order status operations
 */
class KundeModel extends BaseModel
{
    /**
     * Get all ordered articles with their status (from all orders)
     * Note: In later exercises, this will be filtered by customer session
     *
     * @return array All ordered articles with status
     */
    public function getAllOrderedArticles(): array
    {
        $query = "
            SELECT 
                o.ordering_id,
                o.address,
                o.ordering_time,
                a.name as article_name,
                oa.status,
                oa.ordered_article_id
            FROM ordering o
            JOIN ordered_article oa ON o.ordering_id = oa.ordering_id
            JOIN article a ON oa.article_id = a.article_id
            ORDER BY o.ordering_time DESC, a.name
        ";
        
        $result = $this->db->query($query);
        
        if (!$result) {
            return [];
        }
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get ordered articles for a specific order (filtered by ordering_id)
     * Used for session-based customer view
     *
     * @param int $orderingId The order ID from session
     * @return array Ordered articles for this specific order
     */
    public function getOrderedArticlesByOrderId(int $orderingId): array
    {
        $query = "
            SELECT 
                o.ordering_id,
                o.address,
                o.ordering_time,
                a.name as article_name,
                oa.status,
                oa.ordered_article_id
            FROM ordering o
            JOIN ordered_article oa ON o.ordering_id = oa.ordering_id
            JOIN article a ON oa.article_id = a.article_id
            WHERE o.ordering_id = ?
            ORDER BY a.name
        ";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $orderingId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if (!$result) {
            return [];
        }
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get status text based on status code
     *
     * @param int $status Status code (0-3)
     * @return string Status text in German
     */
    public function getStatusText(int $status): string
    {
        return match($status) {
            0 => 'bestellt',
            1 => 'im Ofen',
            2 => 'fertig',
            3 => 'unterwegs',
            4 => 'geliefert',
            default => 'unbekannt'
        };
    }
}
