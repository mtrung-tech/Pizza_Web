<?php
require_once 'App/Core/BaseController.php';
require_once 'App/Model/BaeckerModel.php';

class BaeckerController extends BaseController
{
    /**
     * Process status updates from baker
     * Security: Input validation for status values
     */
    public function processData(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new BaeckerModel();
            
            foreach ($_POST as $key => $value) {
                if (strpos($key, 'pizza_') === 0) {
                    // Validate and sanitize ordered_article_id
                    $orderedArticleId = filter_var(
                        str_replace('pizza_', '', $key), 
                        FILTER_VALIDATE_INT
                    );
                    
                    if ($orderedArticleId === false || $orderedArticleId <= 0) {
                        continue; // Skip invalid IDs
                    }
                    
                    // Validate status value (only allow valid statuses)
                    $status = match($value) {
                        'bestellt' => 0,
                        'im_ofen' => 1,
                        'fertig' => 2,
                        default => null
                    };
                    
                    if ($status !== null) {
                        $model->updatePizzaStatus($orderedArticleId, $status);
                    }
                }
            }
            
            // Redirect to refresh the page (PRG Pattern)
            header('Location: baecker.php');
            exit;
        }
    }

    /**
     * Get pizzas in preparation
     */
    private function getData(): array
    {
        $model = new BaeckerModel();
        $pizzas = $model->getPizzasInPreparation();
        
        return ['pizzas' => $pizzas];
    }

    /**
     * Generate HTML response
     */
    public function generateResponse(): void
    {
        $data = $this->getData();
        $this->renderHtml('App/View/baecker.view.php', $data);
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
