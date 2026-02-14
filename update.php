<?php
include 'components/pdo.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!empty($_POST["id"]) && !empty($_POST["firstname"]) && !empty($_POST["lastname"])) {
        $id = $_POST["id"];
        $firstname = trim($_POST["firstname"]);
        $lastname = trim($_POST["lastname"]);
        
        $stmt = $pdo->prepare("UPDATE users SET firstname = ?, lastname = ? WHERE id = ?");
        $stmt->execute([$firstname, $lastname, $id]);
        
        header("Location: view.php?updated=1");
        exit;
    } else {
        $error = "Please fill in all fields.";
    }
}

// Get user data if ID is provided
$user = null;
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        header("Location: view.php?error=notfound");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <h1 class="h4 mb-4 text-center">Update User</h1>
                        
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <?php if ($user): ?>
                            <form method="post" class="needs-validation" novalidate>
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">
                                
                                <div class="mb-3">
                                    <label for="firstname" class="form-label">First Name</label>
                                    <input type="text" id="firstname" name="firstname" class="form-control" 
                                           value="<?php echo htmlspecialchars($user['firstname']); ?>" 
                                           placeholder="Enter first name" required>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="lastname" class="form-label">Last Name</label>
                                    <input type="text" id="lastname" name="lastname" class="form-control" 
                                           value="<?php echo htmlspecialchars($user['lastname']); ?>" 
                                           placeholder="Enter last name" required>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">Update User</button>
                                    <button type="button" class="btn btn-secondary btn-lg mt-2" 
                                            onclick="window.location.href='view.php'">Cancel</button>
                                </div>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                No user selected. Please select a user from the <a href="view.php">users list</a>.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>