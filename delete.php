<?php
include 'components/pdo.php';

// Handle deletion
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"])) {
    $id = $_POST["id"];
    
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    
    header("Location: view.php?deleted=1");
    exit;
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
    <title>Delete User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <h1 class="h4 mb-4 text-center text-danger">Delete User</h1>
                        
                        <?php if ($user): ?>
                            <div class="alert alert-warning">
                                <strong>Warning!</strong> Are you sure you want to delete this user? This action cannot be undone.
                            </div>
                            
                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="card-title">User Details</h5>
                                    <p class="mb-1"><strong>ID:</strong> <?php echo htmlspecialchars($user['id']); ?></p>
                                    <p class="mb-1"><strong>First Name:</strong> <?php echo htmlspecialchars($user['firstname']); ?></p>
                                    <p class="mb-0"><strong>Last Name:</strong> <?php echo htmlspecialchars($user['lastname']); ?></p>
                                </div>
                            </div>
                            
                            <form method="post">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-danger btn-lg">Confirm Delete</button>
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