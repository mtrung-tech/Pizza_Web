<?php
require_once 'App/Core/BaseController.php';
require_once 'App/Model/BestellungModel.php';

class BestellungController extends BaseController
{
    /**
     * Process incoming order data (POST)
     * Implements PRG Pattern: POST → Redirect → GET
     */
    public function processData(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bestellen'])) {
            $address = $_POST['adresse'] ?? '';
            $cart = $_POST['warenkorb'] ?? [];
            
            if (!empty($address) && !empty($cart)) {
                $model = new BestellungModel();
                $orderingId = $model->createOrder($address);
                
                if ($orderingId) {
                    foreach ($cart as $articleId) {
                        $model->addArticleToOrder($orderingId, (int)$articleId);
                    }
                    // PRG Pattern: Redirect with success message
                    header('Location: kunde.php?message=success');
                    exit;
                }
            }
            // PRG Pattern: Redirect with error message
            header('Location: bestellung.php?message=error');
            exit;
        }
    }

    /**
     * Get all pizzas from database
     */
    private function getData(): array
    {
        $model = new BestellungModel();
        $pizzas = $model->getAllPizzas();
        return ['pizzas' => $pizzas];
    }

    /**
     * Generate HTML response
     */
    public function generateResponse(): void
    {
        $data = $this->getData();
        $this->renderHtml('App/View/bestellung.view.php', $data);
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
