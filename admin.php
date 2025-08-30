<?php
session_start();
if (!isset($_SESSION["admin_user"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="IMAGES/favicon.ico" type="image/x-icon">
    <title>Admin - Update Tracking</title>
    <link rel="stylesheet" href="CSS/admin-style.css">
</head>
<body>
<div class="admin-container">
    <h1>Update Tracking Information</h1>

    <!-- Form 1: Update Tracking History -->
    <form method="post">
        <label for="receiver_name">Receiver Name:</label>
        <input type="text" name="receiver_name" id="receiver_name" required>

        <label for="tracking_number">Tracking Number:</label>
        <input type="text" name="tracking_number" id="tracking_number" required>

        <label for="status">Status:</label>
        <input type="text" name="status" id="status" required>

        <label for="location">Location:</label>
        <input type="text" name="location" id="location" required>

        <button type="submit" name="update">Update Tracking Info</button>
    </form>

    <?php
    if (isset($_POST['update'])) {
        $tracking_number = trim($_POST['tracking_number']);
        $receiver_name = trim($_POST['receiver_name']);
        $status = trim($_POST['status']);
        $location = trim($_POST['location']);
        $timestamp = date('Y-m-d H:i:s');
        $data_file = 'tracking_data.json';

        $data = file_exists($data_file) ? json_decode(file_get_contents($data_file), true) : [];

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
        echo "<p class='success'>Tracking info for <strong>$tracking_number</strong> updated.</p>";
    }
    ?>

    <hr>

    <!-- Form 2: Waybill Information -->
    <h2>Enter Shipment Waybill Information</h2>
    <form method="post">
        <h3>Sender Details</h3>
        <input type="text" name="sender_email" placeholder="Sender Email" required>
        <input type="text" name="sender_name" placeholder="Sender Name" required>
        <input type="text" name="sender_phone" placeholder="Sender Phone" required>
        <input type="text" name="sender_address" placeholder="Sender Address" required>

        <h3>Receiver Details</h3>
        <input type="text" name="receiver_email" placeholder="Receiver Email" required>
        <input type="text" name="receiver_name" placeholder="Receiver Name" required>
        <input type="text" name="receiver_phone" placeholder="Receiver Phone" required>
        <input type="text" name="receiver_address" placeholder="Receiver Address" required>

        <h3>Shipment Information</h3>
        <input type="text" name="dispatched_date" placeholder="Dispatched Date" required>
        <input type="text" name="arrival_date" placeholder="Expected Arrival Date" required>
        <input type="text" name="weight" placeholder="Weight (e.g., 10.5 kg)" required>
        <input type="text" name="content" placeholder="Content" required>
        <input type="text" name="description" placeholder="Package Description" required>
        <input type="text" name="waybill_tracking_number" placeholder="Tracking Number" required>

        <button type="submit" name="save_waybill">Save Waybill Info</button>
    </form>

    <?php
    if (isset($_POST['save_waybill'])) {
        $tracking_number = $_POST['waybill_tracking_number'];
        $data_file = 'tracking_data.json';

        $data = file_exists($data_file) ? json_decode(file_get_contents($data_file), true) : [];

        if (!isset($data[$tracking_number])) {
            $data[$tracking_number] = [];
        }

        $data[$tracking_number] = array_merge($data[$tracking_number], [
            'receiver_name' => $_POST['receiver_name'],
            'receiver_email' => $_POST['receiver_email'],
            'receiver_phone' => $_POST['receiver_phone'],
            'receiver_address' => $_POST['receiver_address'],
            'sender_name' => $_POST['sender_name'],
            'sender_email' => $_POST['sender_email'],
            'sender_phone' => $_POST['sender_phone'],
            'sender_address' => $_POST['sender_address'],
            'status' => $data[$tracking_number]['status'] ?? 'Created',
            'location' => $data[$tracking_number]['location'] ?? 'Origin',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        file_put_contents($data_file, json_encode($data, JSON_PRETTY_PRINT));

        echo "<h3>Waybill for Tracking Number: <strong>$tracking_number</strong> saved successfully.</h3>";
    }
    ?>

    <p><a href="logout.php">Logout</a></p>
</div>
</body>
</html>
