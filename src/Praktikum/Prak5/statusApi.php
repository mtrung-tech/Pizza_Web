<?php
/**
 * Status API Endpoint
 * Returns pizza status data in JSON format
 * No HTML output - only JSON
 */

require_once 'App/Controller/StatusApiController.php';

$controller = new StatusApiController();
$controller->handleRequest();
