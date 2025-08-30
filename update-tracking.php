<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tracking_number = $_POST['tracking_number'] ?? '';
    $receiver_name = $_POST['receiver_name'] ?? '';
    $status = $_POST['status'] ?? '';
    $location = $_POST['location'] ?? '';
    $data_file = 'tracking_data.json';

    if (!$tracking_number || !$status) {
        echo "Missing tracking number or status.";
        exit;
    }

    $data = [];
    if (file_exists($data_file)) {
        $data = json_decode(file_get_contents($data_file), true);
    }

    $timestamp = date('Y-m-d H:i:s');

    if (!isset($data[$tracking_number])) {
        $data[$tracking_number] = [];
    }

    if (!isset($data[$tracking_number]['history'])) {
        $data[$tracking_number]['history'] = [];
    }

    $data[$tracking_number]['history'][] = [
        'date' => $timestamp,
        'status' => $status,
        'location' => $location
    ];

    $data[$tracking_number]['receiver_name'] = $receiver_name;
    $data[$tracking_number]['status'] = $status;
    $data[$tracking_number]['location'] = $location;
    $data[$tracking_number]['updated_at'] = $timestamp;

    file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));

    echo "<h3>Tracking info updated for $tracking_number.</h3><a href='admin.html'>Back</a>";
} else {
    echo "Unknown Error";
    header("Location: index.html");
    exit;
}
