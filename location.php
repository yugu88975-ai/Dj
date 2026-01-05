<?php
// save_location.php
// इस फाइल को अपने सर्वर पर अपलोड करो

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// डेटा स्टोर करने के लिए फाइल
$data_file = 'location_data.json';

// POST डेटा प्राप्त करें
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if ($data) {
        // नया डेटा जोड़ें
        $new_entry = [
            'id' => uniqid('loc_', true),
            'lat' => $data['lat'],
            'lng' => $data['lng'],
            'accuracy' => $data['accuracy'],
            'timestamp' => date('Y-m-d H:i:s'),
            'ip' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT']
        ];
        
        // मौजूदा डेटा पढ़ें
        $existing_data = [];
        if (file_exists($data_file)) {
            $existing_content = file_get_contents($data_file);
            if (!empty($existing_content)) {
                $existing_data = json_decode($existing_content, true);
                if (!is_array($existing_data)) {
                    $existing_data = [];
                }
            }
        }
        
        // नया डेटा जोड़ें
        $existing_data[] = $new_entry;
        
        // सिर्फ आखिरी 100 एंट्रीज रखें
        if (count($existing_data) > 100) {
            $existing_data = array_slice($existing_data, -100);
        }
        
        // फाइल में सेव करें
        file_put_contents($data_file, json_encode($existing_data, JSON_PRETTY_PRINT));
        
        echo json_encode(['status' => 'success', 'message' => 'Location saved']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
    }
} 
// GET रिक्वेस्ट के लिए (एडमिन डेटा पाने के लिए)
elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (file_exists($data_file)) {
        $content = file_get_contents($data_file);
        if (!empty($content)) {
            $data = json_decode($content, true);
            if (is_array($data)) {
                // आखिरी लोकेशन रिटर्न करो
                $last_location = end($data);
                echo json_encode([
                    'status' => 'success',
                    'last_location' => $last_location,
                    'all_locations' => $data
                ]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'No data available']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No data available']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No data file found']);
    }
}
?>