<?php
require_once 'App/Core/BaseController.php';
require_once 'App/Model/BaeckerModel.php';

class BaeckerController extends BaseController
{
    /**
     * Process status updates from baker
     */
    public function processData(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $model = new BaeckerModel();
            
            foreach ($_POST as $key => $value) {
                if (strpos($key, 'pizza_') === 0) {
                    $orderedArticleId = (int)str_replace('pizza_', '', $key);
                    $status = match($value) {
                        'bestellt' => 0,
                        'im_ofen' => 1,
                        'fertig' => 2,
                        default => 0
                    };
                    $model->updatePizzaStatus($orderedArticleId, $status);
                }
            }
            
            // Redirect to refresh the page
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
