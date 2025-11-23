<?php
require_once 'App/Core/DebugHelper.php';
require_once 'App/Model/BestellungModel.php';

echo "<h1>Database Connection Test</h1>";

try {
    $model = new BestellungModel();
    echo "<p style='color:green;'>✓ Database connection successful!</p>";
    
    echo "<h2>Pizzas in database:</h2>";
    $pizzas = $model->getAllPizzas();
    dump($pizzas);
    
    echo "<h2>Test Order Creation:</h2>";
    $testAddress = "Test Address - " . date('Y-m-d H:i:s');
    $orderingId = $model->createOrder($testAddress);
    
    if ($orderingId) {
        echo "<p style='color:green;'>✓ Order created with ID: $orderingId</p>";
        
        // Add first pizza to order
        $result = $model->addArticleToOrder($orderingId, 1);
        if ($result) {
            echo "<p style='color:green;'>✓ Article added to order</p>";
        } else {
            echo "<p style='color:red;'>✗ Failed to add article to order</p>";
        }
    } else {
        echo "<p style='color:red;'>✗ Failed to create order</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red;'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
