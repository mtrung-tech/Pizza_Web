/**
 * Customer Page JavaScript
 * Handles real-time status updates using Fetch API
 */

/**
 * Fetches order status data from the server
 * @returns {Promise<void>}
 */
async function requestData() {
    try {
        const response = await fetch("statusApi.php");
        
        if (!response.ok) {
            throw new Error(`Fehler: ${response.status}`);
        }
        
        const data = await response.json();
        process(data);
    } catch (error) {
        console.error("Übertragung fehlgeschlagen:", error);
    }
}

/**
 * Processes the received data and updates the DOM
 * @param {Object} data - Response object with orderItems array
 */
function process(data) {
    console.log("Empfangene Daten:", data);
    
    // Check if we have order items
    if (!data.success || !data.orderItems || data.orderItems.length === 0) {
        return;
    }
    
    // Update each order item's status
    data.orderItems.forEach(item => {
        const element = document.querySelector(`[data-ordered-article-id="${item.ordered_article_id}"]`);
        if (element) {
            const statusSpan = element.querySelector('.status-text');
            if (statusSpan) {
                // Update status text if it changed
                if (statusSpan.textContent !== item.status_text) {
                    statusSpan.textContent = item.status_text;
                    console.log(`Status aktualisiert: ${item.article_name} -> ${item.status_text}`);
                }
            }
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    console.log('Customer page JavaScript loaded');
    
    // Initial data request - einmal sofort
    requestData();
    
    // Polling: dann alle 2 Sekunden
    setInterval(requestData, 2000);
});
