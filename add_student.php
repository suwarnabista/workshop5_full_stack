<?php
require 'header.php';
require 'functions.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name   = formatName($_POST['name'] ?? '');
        $email  = $_POST['email'] ?? '';
        $skills = $_POST['skills'] ?? '';

        if ($name === '') {
            throw new Exception("Name is required");
        }

        if (!validateEmail($email)) {
            throw new Exception("Invalid email address");
        }

        if ($skills === '') {
            throw new Exception("Skills are required");
        }

        $skillsArray = cleanSkills($skills);
        saveStudent($name, $email, $skillsArray);

        $message = "Student information saved successfully.";
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<h2>Add Student Information</h2>
<p><?php echo htmlspecialchars($message); ?></p>

<form method="post">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <textarea name="skills" placeholder="Skills (comma-separated)" required></textarea>
    <button type="submit">Save Student</button>
</form>

<?php require 'footer.php'; ?>
