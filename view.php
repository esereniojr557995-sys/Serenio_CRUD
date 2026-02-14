<?php
include "components/pdo.php";

// Handle Delete All
if (isset($_GET['action']) && $_GET['action'] === 'deleteall') {
    $stmt = $pdo->prepare("DELETE FROM users");
    $stmt->execute();
    header("Location: view.php?deletedall=1");
    exit;
}

$sql = "SELECT * FROM users";
$stmt = $pdo->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>View Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 mb-0">Users</h1>
      <div>
        <a href="add.php" class="btn btn-primary me-2">Add User</a>
        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAllModal">Delete All</button>
      </div>
    </div>

    <?php if (isset($_GET["updated"]) && $_GET["updated"] == 1): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        User updated successfully!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    
    <?php if (isset($_GET["deleted"]) && $_GET["deleted"] == 1): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        User deleted successfully!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    
    <?php if (isset($_GET["deletedall"]) && $_GET["deletedall"] == 1): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        All users deleted successfully!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    
    <?php if (isset($_GET["error"]) && $_GET["error"] == "notfound"): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        User not found!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="card shadow-sm">
      <div class="card-body">
        <?php if (count($users) > 0): ?>
          <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th scope="col">ID</th>
                  <th scope="col">First Name</th>
                  <th scope="col">Last Name</th>
                  <th scope="col" class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($users as $user): ?>
                  <tr>
                    <td><?php echo htmlspecialchars((string) $user["id"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo htmlspecialchars($user["firstname"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td><?php echo htmlspecialchars($user["lastname"], ENT_QUOTES, "UTF-8"); ?></td>
                    <td class="text-end">
                      <a href="update.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-primary me-1">Edit</a>
                      <a href="delete.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="text-muted mb-0">No users found. Add your first user.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Delete All Confirmation Modal -->
  <div class="modal fade" id="deleteAllModal" tabindex="-1" aria-labelledby="deleteAllModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="deleteAllModalLabel">Delete All Users</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="alert alert-warning">
            <strong>Warning!</strong> Are you sure you want to delete ALL users? This action cannot be undone.
          </div>
          <p>This will permanently delete all <?php echo count($users); ?> user(s) from the database.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <a href="view.php?action=deleteall" class="btn btn-danger">Yes, Delete All</a>
        </div>
      </div>
    </div>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>