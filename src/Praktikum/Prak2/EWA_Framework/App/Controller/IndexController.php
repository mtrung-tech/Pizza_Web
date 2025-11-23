<?php
require_once 'App/Core/BaseController.php';
require_once 'App/Model/IndexModel.php';

class IndexController extends BaseController {
    /**
     * Process incoming HTTP request data (not needed for home page)
     */
    public function processData(): void {
        // No data processing needed for home page
    }

    /**
     * Get data for home page
     */
    private function getData(): array {
        return [
            'title' => 'Willkommen beim Pizzaservice!',
            'pages' => [
                ['url' => 'bestellung.php', 'name' => 'Speisekarte', 'description' => 'Pizza bestellen'],
                ['url' => 'kunde.php', 'name' => 'Lieferstatus', 'description' => 'Bestellstatus ansehen'],
                ['url' => 'baecker.php', 'name' => 'Bäcker', 'description' => 'Pizzen vorbereiten'],
                ['url' => 'fahrer.php', 'name' => 'Fahrer', 'description' => 'Lieferungen verwalten']
            ]
        ];
    }

    /**
     * Generate HTML response
     */
    public function generateResponse(): void {
        $data = $this->getData();
        $this->renderHtml('App/View/index.view.php', $data);
    }

    /**
     * Handle the full request lifecycle
     */
    public function handleRequest(): void {
        $this->processData();
        $this->generateResponse();
    }
}
