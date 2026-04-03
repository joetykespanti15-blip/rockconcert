<?php require_once 'core/dbConfig.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rock Concert Management</title>
</head>
<body>

    <?php
    // Prepare statement to select all concert attendees
    $stmt = $pdo->prepare("SELECT * FROM concert_attendance");
    if ($stmt->execute()) {
        $allAttendees = $stmt->fetchAll();
        // Demonstrate fetchAll() using print_r and <pre> tags
        echo "<pre>";
        print_r($allAttendees);
        echo "</pre>";
    }
    ?>

    <hr>

    <?php
    // Selecting a specific attendee (ID 1) to demonstrate single fetch
    $stmt = $pdo->prepare("SELECT * FROM concert_attendance WHERE id = 1");
    if ($stmt->execute()) {
        $singleAttendee = $stmt->fetch();
        // Demonstrate fetch() using print_r and <pre> tags
        echo "<pre>";
        print_r($singleAttendee);
        echo "</pre>";
    }
    ?>

    <hr>

    <h3>Rock Concert Attendance Table</h3>
    <table border="1">
        <thead>
            <tr>
                <th>Fan Name</th>
                <th>Band</th>
                <th>Venue</th>
                <th>Price</th>
                <th>VIP?</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $tableStmt = $pdo->prepare("SELECT * FROM concert_attendance");
            $tableStmt->execute();
            $rows = $tableStmt->fetchAll();

            foreach ($rows as $row) {
                echo "<tr>";
                echo "<td>" . $row['fan_name'] . "</td>";
                echo "<td>" . $row['band_name'] . "</td>";
                echo "<td>" . $row['venue_name'] . "</td>";
                echo "<td>" . $row['ticket_price'] . "</td>";
                echo "<td>" . ($row['is_vip'] ? 'Yes' : 'No') . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>