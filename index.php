<?php
require_once 'db.php';

$sql = "SELECT * FROM software_engineer_apps ORDER BY date_added DESC";
$stmt = $pdo->query($sql);
$applicants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Applicant Dashboard - Software Engineering</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f9; color: #333; }
        h2 { color: #2c3e50; }
        .btn { text-decoration: none; padding: 10px 15px; background-color: #007BFF; color: white; border-radius: 4px; font-weight: bold; }
        .btn:hover { background-color: #0056b3; }
        .action-btn { text-decoration: none; padding: 5px 10px; margin-right: 5px; border-radius: 3px; color: white; font-size: 0.9em; }
        .edit { background-color: #28a745; }
        .edit:hover { background-color: #218838; }
        .delete { background-color: #dc3545; }
        .delete:hover { background-color: #c82333; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #2c3e50; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body>

    <h2>Software Engineer Applicants Dashboard</h2>
    <a href="create.php" class="btn">+ Submit New Application</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Exp (Yrs)</th>
                <th>Degree</th>
                <th>Certifications</th>
                <th>Specialization</th>
                <th>Date Applied</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($applicants) > 0): ?>
                <?php foreach ($applicants as $app): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($app['id']); ?></td>
                        <td><?php echo htmlspecialchars($app['first_name'] . ' ' . $app['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($app['email']); ?></td>
                        <td><?php echo htmlspecialchars($app['phone']); ?></td>
                        <td><?php echo htmlspecialchars($app['years_experience']); ?></td>
                        <td><?php echo htmlspecialchars($app['highest_degree']); ?></td>
                        <td><?php echo htmlspecialchars($app['certifications']); ?></td>
                        <td><?php echo htmlspecialchars($app['preferred_specialization']); ?></td>
                        <td><?php echo date("M d, Y", strtotime($app['date_added'])); ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $app['id']; ?>" class="action-btn edit">Edit</a>
                            <a href="delete.php?id=<?php echo $app['id']; ?>" class="action-btn delete" onclick="return confirm('Are you sure you want to delete this applicant?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" style="text-align: center; padding: 20px;">No applications found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>