<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Track Package</title>
    <link rel="icon" href="IMAGES/favicon.ico" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <?php
    $tracking_number = trim($_GET['tracking_number'] ?? '');
    $data_file = 'tracking_data.json';

    if (!file_exists($data_file)) {
        echo "<div class='alert alert-danger'>No tracking data file found.</div>";
        exit;
    }

    $data = json_decode(file_get_contents($data_file), true);

    if (isset($data[$tracking_number])) {
        $info = $data[$tracking_number];
        echo "<div class='card mb-4'>
                <div class='card-body'>
                    <h4 class='card-title'>Delivery Status</h4>
                    <p class='card-text'><strong>Receiver:</strong> {$info['receiver_name']}</p>
                    <p class='card-text'><strong>Status:</strong> {$info['status']}</p>
                    <p class='card-text'><strong>Location:</strong> {$info['location']}</p>
                    <p class='card-text'><strong>Updated:</strong> {$info['updated_at']}</p>
                </div>
              </div>";

        $history = $info['history'] ?? [];
        if (!empty($history)) {
            echo "<div class='card'>
                    <div class='card-header bg-success text-white'>
                        <strong>Shipment Tracking History</strong>
                    </div>
                    <div class='card-body'>";
            foreach ($history as $event) {
                echo "<div class='border-start border-success ps-3 mb-3'>
                        <p class='mb-1'><strong>{$event['date']}</strong></p>
                        <p class='mb-0'>{$event['status']} | Location: {$event['location']}</p>
                      </div>";
            }
            echo "</div></div>";
        }

    } else {
        echo "<div class='alert alert-warning'>Tracking number not found.</div>";
    }
    ?>
</div>
</body>
</html>
