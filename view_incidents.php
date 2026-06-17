<?php
// view_incidents.php
// Displays a table of all recorded security incidents.

session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->query(
    'SELECT i.id, i.incident_type, i.description, i.location, i.reported_at, i.created_at, u.name AS reported_by
     FROM incidents i
     JOIN users u ON i.user_id = u.id
     ORDER BY i.created_at DESC'
);
$incidents = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Incidents - Security Incident Reporting System</title>
</head>
<body>
    <h1>Incident Reports</h1>
    <p><a href="index.php">Back to Home</a></p>
    <?php if (empty($incidents)): ?>
        <p>No incidents have been recorded yet.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Location</th>
                    <th>Reported Date</th>
                    <th>Recorded By</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($incidents as $incident): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($incident['id']); ?></td>
                        <td><?php echo htmlspecialchars($incident['incident_type']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($incident['description'])); ?></td>
                        <td><?php echo htmlspecialchars($incident['location']); ?></td>
                        <td><?php echo htmlspecialchars($incident['reported_at']); ?></td>
                        <td><?php echo htmlspecialchars($incident['reported_by']); ?></td>
                        <td><?php echo htmlspecialchars($incident['created_at']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
