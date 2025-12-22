<?php

require_once 'App/Core/BaseModel.php';

/**
 * BaeckerModel - Handles baker operations for pizza preparation
 */
class BaeckerModel extends BaseModel
{
    /**
     * Get all ordered pizzas that need to be prepared (status 0-2)
     *
     * @return array List of pizzas with their current status
     */
    public function getPizzasInPreparation(): array
    {
        $query = "
            SELECT 
                oa.ordered_article_id,
                a.name as article_name,
                oa.status,
                o.ordering_id,
                o.address
            FROM ordered_article oa
            JOIN article a ON oa.article_id = a.article_id
            JOIN ordering o ON oa.ordering_id = o.ordering_id
            WHERE oa.status < 3
            ORDER BY o.ordering_time, a.name
        ";
        
        $result = $this->db->query($query);
        
        if (!$result) {
            return [];
        }
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Update the status of a specific pizza
     *
     * @param int $orderedArticleId The ordered_article_id
     * @param int $status New status (0=bestellt, 1=im Ofen, 2=fertig)
     * @return bool Success status
     */
    public function updatePizzaStatus(int $orderedArticleId, int $status): bool
    {
        $stmt = $this->db->prepare("UPDATE ordered_article SET status = ? WHERE ordered_article_id = ?");
        $stmt->bind_param("ii", $status, $orderedArticleId);
        
        return $stmt->execute();
    }

    /**
     * Get status text based on status code
     *
     * @param int $status Status code (0-2)
     * @return string Status text in German
     */
    public function getStatusText(int $status): string
    {
        return match($status) {
            0 => 'bestellt',
            1 => 'im Ofen',
            2 => 'fertig',
            default => 'unbekannt'
        };
    }
}
