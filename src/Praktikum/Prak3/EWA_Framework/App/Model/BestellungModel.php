<?php
require_once 'App/Core/BaseModel.php';

class BestellungModel extends BaseModel
{
    public function getAll(): array
    {
        $sql = "SELECT article_id, name, picture, price FROM article ORDER BY name";
        $result = $this->db->query($sql);

        if (!$result) {
            throw new RuntimeException('DB-Fehler: ' . $this->db->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function createOrder(string $address): int|false
    {
        $stmt = $this->db->prepare("INSERT INTO ordering (address) VALUES (?)");
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('s', $address);

        if (!$stmt->execute()) {
            return false;
        }

        return (int)$this->db->insert_id;
    }

    public function addOrderedArticle(int $orderingId, int $articleId, int $status = 0): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO ordered_article (ordering_id, article_id, status)
            VALUES (?, ?, ?)
        ");

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('iii', $orderingId, $articleId, $status);

        return $stmt->execute();
    }
}
