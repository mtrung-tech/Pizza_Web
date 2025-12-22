<?php
require_once 'App/Core/BaseController.php';
require_once 'App/Model/BestellungModel.php';

class BestellungController extends BaseController
{
    private BestellungModel $model;

    public function __construct()
    {
        $this->model = new BestellungModel();
    }

    public function processData(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['bestellen'])) {
            return;
        }

        $address = trim($_POST['adresse'] ?? '');
        $cart    = $_POST['warenkorb'] ?? [];

        // Adresse validieren
        if ($address === '' || mb_strlen($address) > 200) {
            header('Location: bestellung.php?message=error');
            exit;
        }

        // Warenkorb validieren
        if (!is_array($cart) || empty($cart)) {
            header('Location: bestellung.php?message=error');
            exit;
        }

        // IDs sanitizen
        $sanitizedCart = [];
        foreach ($cart as $articleId) {
            $id = filter_var($articleId, FILTER_VALIDATE_INT);
            if ($id !== false && $id > 0) {
                $sanitizedCart[] = (int)$id;
            }
        }

        if (empty($sanitizedCart)) {
            header('Location: bestellung.php?message=error');
            exit;
        }

        $orderId = $this->model->createOrder($address);
        if (!$orderId) {
            header('Location: bestellung.php?message=error');
            exit;
        }

        foreach ($sanitizedCart as $articleId) {
            // kompatibel zu deinem alten Schema
            $this->model->addOrderedArticle($orderId, $articleId, 0);
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['ordering_id'] = $orderId;

        header('Location: kunde.php?message=success');
        exit;
    }

    private function getData(): array
    {
        // Alte View erwartet "articles"
        $articles = $this->model->getAll();

        return [
            'pageTitle' => 'Bestellung',
            'articles'  => $articles,
            // damit die View error anzeigen kann
            'message'   => ($_GET['message'] ?? null),
        ];
    }

    public function generateResponse(): void
    {
        // Alte View erwartet ['data' => ...]
        $data = $this->getData();
        $this->renderHtml('App/View/Bestellung.view.php', ['data' => $data]);
    }

    public function handleRequest(): void
    {
        $this->processData();
        $this->generateResponse();
    }
}
