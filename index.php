<?php
// db_display_province_prefix.php - With "PROVINCE DE" prefix (ALL CAPS)

// Database configuration
$host = 'localhost';
$dbname = 'mycountry';
$username = 'root'; // Change this
$password = ''; // Change this

// Function to convert string to uppercase with proper UTF-8 handling
function toUpper($string) {
    return mb_strtoupper(trim($string), 'UTF-8');
}

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    $result = [];
    
    // Get all provinces
    $stmt = $pdo->query("SELECT * FROM provinces ORDER BY PROVINCE_NAME");
    $provinces = $stmt->fetchAll();
    
    foreach ($provinces as $province) {
        // Add "PROVINCE DE" prefix to province name
        $provinceName = "PROVINCE DE " . toUpper($province['PROVINCE_NAME']);
        $result[$provinceName] = [];
        
        // Get communes for this province
        $stmt2 = $pdo->prepare("SELECT * FROM communes WHERE PROVINCE_ID = ? ORDER BY COMMUNE_NAME");
        $stmt2->execute([$province['PROVINCE_ID']]);
        $communes = $stmt2->fetchAll();
        
        foreach ($communes as $commune) {
            $communeName = toUpper($commune['COMMUNE_NAME']);
            $result[$provinceName][$communeName] = [];
            
            // Get zones for this commune
            $stmt3 = $pdo->prepare("SELECT * FROM zones WHERE COMMUNE_ID = ? ORDER BY ZONE_NAME");
            $stmt3->execute([$commune['COMMUNE_ID']]);
            $zones = $stmt3->fetchAll();
            
            foreach ($zones as $zone) {
                $zoneName = toUpper($zone['ZONE_NAME']);
                $result[$provinceName][$communeName][$zoneName] = [];
                
                // Get collines for this zone
                $stmt4 = $pdo->prepare("SELECT COLLINE_NAME FROM collines WHERE ZONE_ID = ? ORDER BY COLLINE_NAME");
                $stmt4->execute([$zone['ZONE_ID']]);
                $collines = $stmt4->fetchAll();
                
                foreach ($collines as $colline) {
                    $result[$provinceName][$communeName][$zoneName][] = toUpper($colline['COLLINE_NAME']);
                }
            }
        }
    }
    
    // Output JSON
    header('Content-Type: application/json');
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    
} catch(PDOException $e) {
    die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
}