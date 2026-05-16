<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/csrf.php';

$conn = getDbConnection();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF check
    if (!validateCSRF($_POST['csrf_token'])) {
        die("Invalid CSRF token");
    }

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // VALIDATION
    if (empty($username)) $errors[] = "Username is required";
    if (strlen($username) < 3) $errors[] = "Username must be at least 3 characters";

    if (empty($email)) $errors[] = "Email is required";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";

    if (empty($password)) $errors[] = "Password is required";
    elseif (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";

    // CHECK DUPLICATE
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "Username or Email already exists";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, 'customer')");
            $stmt->bind_param("sss", $username, $email, $hashedPassword);
            $stmt->execute();

            header("Location: login.php?success=1");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Chicken Inasal System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
<h2>Register</h2>

<?php foreach ($errors as $error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<?php endforeach; ?>

<form method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo generateCSRF(); ?>">

    <label>Username</label>
    <input type="text" name="username" required><br><br>
    
    <label>Email</label>
    <input type="email" name="email" required><br><br>
    
    <label>Password</label>
    <input type="password" name="password" required><br><br>
    
    <button type="submit">Register</button>
</form>

<p><a href="login.php">Already have an account? Login here</a></p>

</div>

</body>
</html>