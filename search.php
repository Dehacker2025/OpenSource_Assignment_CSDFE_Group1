<?php
// search.php
// Search incidents by incident ID in the Security Incident Reporting System.

session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$message = '';
$incident = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $incidentId = trim($_POST['incident_id'] ?? '');

    if ($incidentId === '' || !ctype_digit($incidentId)) {
        $message = 'Please enter a valid numeric Incident ID.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT i.id, i.incident_type, i.description, i.location, i.reported_at, i.created_at, u.name AS reported_by
             FROM incidents i
             JOIN users u ON i.user_id = u.id
             WHERE i.id = ?'
        );
        $stmt->execute([$incidentId]);
        $incident = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$incident) {
            $message = 'No incident found with that ID.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Incident - Security Incident Reporting System</title>
</head>
<body>
    <h1>Search Incident by ID</h1>
    <p><a href="index.php">Back to Home</a></p>
    <form method="post" action="search.php">
        <div>
            <label for="incident_id">Incident ID:</label>
            <input type="text" id="incident_id" name="incident_id" required>
        </div>
        <button type="submit">Search</button>
    </form>

    <?php if ($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php if ($incident): ?>
        <h2>Incident Details</h2>
        <ul>
            <li><strong>ID:</strong> <?php echo htmlspecialchars($incident['id']); ?></li>
            <li><strong>Type:</strong> <?php echo htmlspecialchars($incident['incident_type']); ?></li>
            <li><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($incident['description'])); ?></li>
            <li><strong>Location:</strong> <?php echo htmlspecialchars($incident['location']); ?></li>
            <li><strong>Reported Date:</strong> <?php echo htmlspecialchars($incident['reported_at']); ?></li>
            <li><strong>Recorded By:</strong> <?php echo htmlspecialchars($incident['reported_by']); ?></li>
            <li><strong>Created At:</strong> <?php echo htmlspecialchars($incident['created_at']); ?></li>
        </ul>
    <?php endif; ?>
</body>
</html>
