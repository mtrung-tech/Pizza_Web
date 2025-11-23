<?php
require_once 'App/Core/BaseController.php';
require_once 'App/Model/FahrerModel.php';

class FahrerController extends BaseController
{
    /**
     * Process status updates and deletions from driver
     */
    public function processData(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new FahrerModel();
            
            // Handle delete requests
            if (isset($_POST['delete_order'])) {
                $orderingId = (int)$_POST['delete_order'];
                $model->deleteCompletedOrder($orderingId);
            }
            // Handle status updates
            else {
                foreach ($_POST as $key => $value) {
                    if (strpos($key, 'order_') === 0) {
                        $orderingId = (int)str_replace('order_', '', $key);
                        $status = match($value) {
                            'fertig' => 2,
                            'unterwegs' => 3,
                            'geliefert' => 4,
                            default => 2
                        };
                        $model->updateOrderStatus($orderingId, $status);
                    }
                }
            }
            
            // Redirect to refresh the page (PRG Pattern)
            header('Location: fahrer.php');
            exit;
        }
    }

    /**
     * Get delivery orders data
     */
    private function getData(): array
    {
        $model = new FahrerModel();
        $orders = $model->getDeliveryOrders();
        
        return ['orders' => $orders];
    }

    /**
     * Generate HTML response
     */
    public function generateResponse(): void
    {
        $data = $this->getData();
        $this->renderHtml('App/View/fahrer.view.php', $data);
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
