<?php
// Emergency Test Script
require_once '../app/Config/Paths.php';
require_once SYSTEMPATH . 'bootstrap.php';

echo "<h1>🧪 EMERGENCY SYSTEM TEST</h1>";

try {
    // Test Database
    $db = \Config\Database::connect();
    echo "✅ Database Connected<br>";
    
    // Test Session
    session_start();
    echo "✅ Session Started<br>";
    
    // Test Base URL
    echo "✅ Base URL: " . base_url() . "<br>";
    
    echo "<h3>🎉 SYSTEM READY!</h3>";
    
} catch (Exception $e) {
    echo "<h3>❌ ERROR:</h3>";
    echo "<pre>" . $e->getMessage() . "</pre>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}