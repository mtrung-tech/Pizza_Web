<?php
require_once 'App/Core/BaseController.php';
require_once 'App/Model/KundeModel.php';

/**
 * StatusApiController - Provides JSON API for pizza status
 * Returns status data without HTML rendering
 */
class StatusApiController extends BaseController
{
    /**
     * Process incoming data - start session
     */
    public function processData(): void
    {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Get status data for the customer's order
     * Uses session management to filter by ordering_id
     *
     * @return array Status data for JSON response
     */
    private function getData(): array
    {
        $model = new KundeModel();
        
        // Check if customer has an active order in session
        if (!isset($_SESSION['ordering_id'])) {
            return [
                'success' => false,
                'message' => 'Keine Bestellung gefunden. Bitte bestellen Sie zuerst eine Pizza.',
                'orderItems' => []
            ];
        }
        
        $orderingId = $_SESSION['ordering_id'];
        $orders = $model->getOrderedArticlesByOrderId($orderingId);
        
        // Transform data for JSON response
        $orderItems = [];
        foreach ($orders as $order) {
            $orderItems[] = [
                'article_name' => $order['article_name'],
                'status' => (int)$order['status'],
                'status_text' => $model->getStatusText($order['status']),
                'address' => $order['address'],
                'ordering_id' => (int)$order['ordering_id'],
                'ordered_article_id' => (int)$order['ordered_article_id']
            ];
        }
        
        return [
            'success' => true,
            'ordering_id' => $orderingId,
            'orderItems' => $orderItems,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }

    /**
     * Generate JSON response (not HTML)
     * Uses renderJson() instead of renderHtml()
     */
    public function generateResponse(): void
    {
        $data = $this->getData();
        
        // Return JSON instead of HTML
        $this->renderJson($data);
    }

    /**
     * Handle the full request lifecycle
     */
    public function handleRequest(): void
    {
        $this->processData();
        $this->generateResponse();
    }
}
