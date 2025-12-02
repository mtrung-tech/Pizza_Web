<?php
require_once 'App/Core/BaseController.php';
require_once 'App/Model/BestellungModel.php';

class BestellungController extends BaseController
{
    /**
     * Process incoming order data (POST)
     * Implements PRG Pattern: POST → Redirect → GET
     * Security: Input validation and sanitization
     */
    public function processData(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bestellen'])) {
            // Input validation and sanitization
            $address = trim($_POST['adresse'] ?? '');
            $cart = $_POST['warenkorb'] ?? [];
            
            // Validate address (not empty, max length)
            if (empty($address) || strlen($address) > 200) {
                header('Location: bestellung.php?message=error');
                exit;
            }
            
            // Validate cart (not empty, all items are integers)
            if (empty($cart) || !is_array($cart)) {
                header('Location: bestellung.php?message=error');
                exit;
            }
            
            // Sanitize cart items (ensure all are valid integers)
            $sanitizedCart = [];
            foreach ($cart as $articleId) {
                $id = filter_var($articleId, FILTER_VALIDATE_INT);
                if ($id !== false && $id > 0) {
                    $sanitizedCart[] = $id;
                }
            }
            
            if (empty($sanitizedCart)) {
                header('Location: bestellung.php?message=error');
                exit;
            }
            
            $model = new BestellungModel();
            $orderingId = $model->createOrder($address);
            
            if ($orderingId) {
                foreach ($sanitizedCart as $articleId) {
                    $model->addArticleToOrder($orderingId, $articleId);
                }
                
                // Store ordering_id in session (replaces previous order)
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['ordering_id'] = $orderingId;
                
                // PRG Pattern: Redirect with success message
                header('Location: kunde.php?message=success');
                exit;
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
