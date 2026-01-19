<?php
require_once 'App/Core/BaseController.php';
require_once 'App/Model/KundeModel.php';

class KundeController extends BaseController
{
    /**
     * Process incoming data (not needed for customer view)
     */
    public function processData(): void
    {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Get all ordered articles with status for the current customer's order
     * Filters by ordering_id stored in session
     */
    private function getData(): array
    {
        $model = new KundeModel();
        
        // Check if customer has an active order in session
        if (!isset($_SESSION['ordering_id'])) {
            return ['orderItems' => [], 'hasOrder' => false];
        }
        
        $orderingId = $_SESSION['ordering_id'];
        $orders = $model->getOrderedArticlesByOrderId($orderingId);
        
        // Add status text to each order item
        $orderItems = [];
        foreach ($orders as $order) {
            $orderItems[] = [
                'article_name' => $order['article_name'],
                'status' => $order['status'],
                'status_text' => $model->getStatusText($order['status']),
                'address' => $order['address'],
                'ordered_article_id' => $order['ordered_article_id']
            ];
        }
        
        return ['orderItems' => $orderItems, 'hasOrder' => true];
    }

    /**
     * Generate HTML response
     */
    public function generateResponse(): void
    {
        $data = $this->getData();
        $this->renderHtml('App/View/kunde.view.php', $data);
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
