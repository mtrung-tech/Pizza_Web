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
        // No data processing needed for customer status view
    }

    /**
     * Get all ordered articles with status
     * Note: Shows ALL pizzas from all orders (customer filtering via sessions in next exercise)
     */
    private function getData(): array
    {
        $model = new KundeModel();
        $orders = $model->getAllOrderedArticles();
        
        // Add status text to each order item
        $orderItems = [];
        foreach ($orders as $order) {
            $orderItems[] = [
                'article_name' => $order['article_name'],
                'status' => $order['status'],
                'status_text' => $model->getStatusText($order['status']),
                'address' => $order['address']
            ];
        }
        
        return ['orderItems' => $orderItems];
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
