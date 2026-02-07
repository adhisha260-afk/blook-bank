<?php
include 'db_connect.php';

// Basic validation (prevent notices)
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$dept = isset($_POST['dept']) ? trim($_POST['dept']) : '';
$year = isset($_POST['year']) ? trim($_POST['year']) : '';
$lastdonated = isset($_POST['lastdonated']) && $_POST['lastdonated'] !== '' ? $_POST['lastdonated'] : null;

// Simple server-side validation
if ($name === '' || $dept === '' || $year === '') {
    echo "<script>alert('Please fill required fields.'); history.back();</script>";
    exit;
}

// Prepared statement to avoid SQL injection
$stmt = $conn->prepare("INSERT INTO donors (name, dept, year, last_donated) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    echo "Prepare failed: " . $conn->error;
    exit;
}
$stmt->bind_param("ssss", $name, $dept, $year, $lastdonated);

if ($stmt->execute()) {
    // Refresh the opener (parent) and close this window/tab
    echo "<script>
            if (window.opener && !window.opener.closed) {
                try {
                    window.opener.location.reload();
                } catch(e) {
                    // if reload fails, try opening blood.html in opener
                    window.opener.location.href = 'blood.html';
                }
            }
            // close this registration tab (allowed because it was opened by script)
            window.close();
          </script>";
} else {
    echo "Error inserting: " . htmlspecialchars($stmt->error);
}

$stmt->close();
$conn->close();
?>
