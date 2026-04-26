<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $years_experience = $_POST['years_experience'];
    $highest_degree = $_POST['highest_degree'];
    $certifications = $_POST['certifications'];
    $preferred_specialization = $_POST['preferred_specialization'];

    $sql = "INSERT INTO software_engineer_apps (first_name, last_name, email, phone, years_experience, highest_degree, certifications, preferred_specialization) 
            VALUES (:first_name, :last_name, :email, :phone, :years_experience, :highest_degree, :certifications, :preferred_specialization)";
    
    $stmt = $pdo->prepare($sql);
    
    $stmt->execute([
        ':first_name' => $first_name,
        ':last_name' => $last_name,
        ':email' => $email,
        ':phone' => $phone,
        ':years_experience' => $years_experience,
        ':highest_degree' => $highest_degree,
        ':certifications' => $certifications,
        ':preferred_specialization' => $preferred_specialization
    ]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Apply - Software Engineer</title>
    <style>body { font-family: Arial, sans-serif; margin: 20px; }</style>
</head>
<body>
    <h2>Software Engineer Application Form</h2>
    <form method="POST" action="">
        <label>First Name:</label><br>
        <input type="text" name="first_name" required><br><br>

        <label>Last Name:</label><br>
        <input type="text" name="last_name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone" required><br><br>

        <label>Years of Experience:</label><br>
        <input type="number" name="years_experience" required><br><br>

        <label>Highest Degree Earned:</label><br>
        <input type="text" name="highest_degree" placeholder="e.g., BS Computer Science"><br><br>

        <label>Certifications (comma separated):</label><br>
        <input type="text" name="certifications" placeholder="e.g., AWS Solutions Architect"><br><br>

        <label>Preferred Specialization:</label><br>
        <select name="preferred_specialization">
            <option value="Frontend">Frontend</option>
            <option value="Backend">Backend</option>
            <option value="Full-Stack">Full-Stack</option>
            <option value="DevOps">DevOps</option>
            <option value="Mobile">Mobile</option>
        </select><br><br>

        <button type="submit" style="padding: 10px 15px; background: #007BFF; color: #fff; border: none; cursor: pointer;">Submit Application</button>
        <a href="index.php" style="margin-left: 10px; text-decoration: none; color: #dc3545;">Cancel</a>
    </form>
</body>
</html>