<?php
// add_incident.php
// Allows authenticated users to record a new security incident.

session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $incidentType = trim($_POST['incident_type'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $reportedAt = trim($_POST['reported_at'] ?? '');

    if ($incidentType === '' || $description === '' || $location === '' || $reportedAt === '') {
        $message = 'All fields are required to record an incident.';
    } else {
        $insert = $pdo->prepare(
            'INSERT INTO incidents (user_id, incident_type, description, location, reported_at, created_at) VALUES (?, ?, ?, ?, ?, NOW())'
        );
        $insert->execute([$_SESSION['user_id'], $incidentType, $description, $location, $reportedAt]);
        $message = 'Incident successfully recorded.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Incident - Security Incident Reporting System</title>
</head>
<body>
    <h1>Add Security Incident</h1>
    <p><a href="index.php">Back to Home</a></p>
    <?php if ($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    <form method="post" action="add_incident.php">
        <div>
            <label for="incident_type">Incident Type:</label>
            <input type="text" id="incident_type" name="incident_type" required>
        </div>
        <div>
            <label for="location">Location:</label>
            <input type="text" id="location" name="location" required>
        </div>
        <div>
            <label for="reported_at">Reported Date:</label>
            <input type="date" id="reported_at" name="reported_at" required>
        </div>
        <div>
            <label for="description">Description:</label>
            <textarea id="description" name="description" rows="5" required></textarea>
        </div>
        <button type="submit">Record Incident</button>
    </form>
</body>
</html>
