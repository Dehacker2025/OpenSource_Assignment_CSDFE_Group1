<?php
// index.php
// Main landing page for the Security Incident Reporting System.

session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Security Incident Reporting System</title>
</head>
<body>
    <h1>Security Incident Reporting System</h1>
    <?php if ($isLoggedIn): ?>
        <p>Welcome, <?php echo htmlspecialchars($userName); ?>!</p>
        <ul>
            <li><a href="add_incident.php">Record Security Incident</a></li>
            <li><a href="view_incidents.php">View Incident Reports</a></li>
            <li><a href="search.php">Search Incident by ID</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    <?php else: ?>
        <p>Please log in or register to use the system.</p>
        <ul>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
        </ul>
    <?php endif; ?>
</body>
</html>
