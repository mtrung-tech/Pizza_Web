<?php

require_once 'App/Core/BaseModel.php';

/**
 * BestellungModel - Handles pizza ordering operations
 */
class BestellungModel extends BaseModel
{
    /**
     * Get all available pizzas from the menu
     *
     * @return array List of pizzas with id, name, picture, and price
     */
    public function getAllPizzas(): array
    {
        $query = "SELECT article_id, name, picture, price FROM article ORDER BY name";
        $result = $this->db->query($query);
        
        if (!$result) {
            return [];
        }
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Create a new order with address
     *
     * @param string $address Delivery address
     * @return int|false The new ordering_id or false on failure
     */
    public function createOrder(string $address): int|false
    {
        $stmt = $this->db->prepare("INSERT INTO ordering (address) VALUES (?)");
        $stmt->bind_param("s", $address);
        
        if ($stmt->execute()) {
            return $this->db->insert_id;
        }
        
        return false;
    }

    /**
     * Add an article to an order
     *
     * @param int $orderingId The order ID
     * @param int $articleId The article ID
     * @return bool Success status
     */
    public function addArticleToOrder(int $orderingId, int $articleId): bool
    {
        $stmt = $this->db->prepare("INSERT INTO ordered_article (ordering_id, article_id, status) VALUES (?, ?, 0)");
        $stmt->bind_param("ii", $orderingId, $articleId);
        
        return $stmt->execute();
    }
}
