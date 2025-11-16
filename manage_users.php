<?php
session_start();
include 'db_config.php';
$conn = getDBConnection();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

// Check if user is admin
$sql = "SELECT is_admin FROM registration WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0 || $result->fetch_assoc()['is_admin'] != 1) {
    echo "Access denied. Admins only.";
    exit;
}

$message = "";

// Handle user admin status updates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['toggle_admin'])) {
        $target_user_id = $_POST['user_id'];
        $current_admin = $_POST['current_admin'];

        $new_admin = $current_admin ? 0 : 1;
        $sql = "UPDATE registration SET is_admin = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $new_admin, $target_user_id);
        if ($stmt->execute()) {
            $message = "User admin status updated successfully.";
        } else {
            $message = "Error updating user admin status.";
        }
        $stmt->close();
    } elseif (isset($_POST['delete_user'])) {
        $target_user_id = $_POST['user_id'];

        // Prevent deleting self
        if ($target_user_id == $user_id) {
            $message = "You cannot delete your own account.";
        } else {
            $sql = "DELETE FROM registration WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $target_user_id);
            if ($stmt->execute()) {
                $message = "User deleted successfully.";
            } else {
                $message = "Error deleting user.";
            }
            $stmt->close();
        }
    }
}

// Fetch all users
$sql = "SELECT id, username, email, is_admin, created_at FROM registration ORDER BY created_at DESC";
$result = $conn->query($sql);
$users = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <h1>Manage Users</h1>
    <a href="admin.php">Back to Admin Dashboard</a>

    <?php if ($message): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <h2>All Users</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Admin</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo $user['is_admin'] ? 'Yes' : 'No'; ?></td>
                    <td><?php echo $user['created_at']; ?></td>
                    <td>
                        <form method="post" style="display: inline;">
                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                            <input type="hidden" name="current_admin" value="<?php echo $user['is_admin']; ?>">
                            <button type="submit" name="toggle_admin"><?php echo $user['is_admin'] ? 'Remove Admin' : 'Make Admin'; ?></button>
                        </form>
                        <form method="post" style="display: inline;">
                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                            <button type="submit" name="delete_user" class="delete-btn">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
