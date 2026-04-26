<?php
require_once 'db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Fetch existing data
$sql = "SELECT * FROM software_engineer_apps WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$applicant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$applicant) {
    die("Applicant not found!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $years_experience = $_POST['years_experience'];
    $highest_degree = $_POST['highest_degree'];
    $certifications = $_POST['certifications'];
    $preferred_specialization = $_POST['preferred_specialization'];

    $update_sql = "UPDATE software_engineer_apps SET 
                    first_name = :first_name, 
                    last_name = :last_name, 
                    email = :email, 
                    phone = :phone, 
                    years_experience = :years_experience, 
                    highest_degree = :highest_degree, 
                    certifications = :certifications, 
                    preferred_specialization = :preferred_specialization 
                   WHERE id = :id";
    
    $update_stmt = $pdo->prepare($update_sql);
    $update_stmt->execute([
        ':first_name' => $first_name,
        ':last_name' => $last_name,
        ':email' => $email,
        ':phone' => $phone,
        ':years_experience' => $years_experience,
        ':highest_degree' => $highest_degree,
        ':certifications' => $certifications,
        ':preferred_specialization' => $preferred_specialization,
        ':id' => $id
    ]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Application</title>
    <style>body { font-family: Arial, sans-serif; margin: 20px; }</style>
</head>
<body>
    <h2>Edit Applicant: <?php echo htmlspecialchars($applicant['first_name'] . ' ' . $applicant['last_name']); ?></h2>
    <form method="POST" action="">
        <label>First Name:</label><br>
        <input type="text" name="first_name" value="<?php echo htmlspecialchars($applicant['first_name']); ?>" required><br><br>

        <label>Last Name:</label><br>
        <input type="text" name="last_name" value="<?php echo htmlspecialchars($applicant['last_name']); ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo htmlspecialchars($applicant['email']); ?>" required><br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($applicant['phone']); ?>" required><br><br>

        <label>Years of Experience:</label><br>
        <input type="number" name="years_experience" value="<?php echo htmlspecialchars($applicant['years_experience']); ?>" required><br><br>

        <label>Highest Degree Earned:</label><br>
        <input type="text" name="highest_degree" value="<?php echo htmlspecialchars($applicant['highest_degree']); ?>"><br><br>

        <label>Certifications:</label><br>
        <input type="text" name="certifications" value="<?php echo htmlspecialchars($applicant['certifications']); ?>"><br><br>

        <label>Preferred Specialization:</label><br>
        <select name="preferred_specialization">
            <option value="Frontend" <?php if($applicant['preferred_specialization'] == 'Frontend') echo 'selected'; ?>>Frontend</option>
            <option value="Backend" <?php if($applicant['preferred_specialization'] == 'Backend') echo 'selected'; ?>>Backend</option>
            <option value="Full-Stack" <?php if($applicant['preferred_specialization'] == 'Full-Stack') echo 'selected'; ?>>Full-Stack</option>
            <option value="DevOps" <?php if($applicant['preferred_specialization'] == 'DevOps') echo 'selected'; ?>>DevOps</option>
            <option value="Mobile" <?php if($applicant['preferred_specialization'] == 'Mobile') echo 'selected'; ?>>Mobile</option>
        </select><br><br>

        <button type="submit" style="padding: 10px 15px; background: #28a745; color: #fff; border: none; cursor: pointer;">Update Application</button>
        <a href="index.php" style="margin-left: 10px; text-decoration: none; color: #dc3545;">Cancel</a>
    </form>
</body>
</html>