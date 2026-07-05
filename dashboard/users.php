<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_role(['admin']);

$success = '';
$error = '';

$roles = ['admin', 'security_agency', 'vigilante', 'village_chief', 'citizen'];
$statuses = ['active', 'inactive', 'blocked'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['add_user'])) {
        $full_name = clean_input($_POST['full_name']);
        $email = clean_input($_POST['email']);
        $phone = clean_input($_POST['phone']);
        $role = $_POST['role'];
        $status = $_POST['status'];
        $password = $_POST['password'];

        if (!in_array($role, $roles) || !in_array($status, $statuses)) {
            $error = "Invalid role or status selected.";
        } elseif (strlen($password) < 6) {
            $error = "Password must be at least 6 characters.";
        } else {
            $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);

            if ($check->rowCount() > 0) {
                $error = "Email already exists.";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare("
                    INSERT INTO users (full_name, email, phone, password, role, status)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$full_name, $email, $phone, $hashed, $role, $status]);

                log_action($pdo, $_SESSION['user_id'], "Added new user: $email as $role");
                $success = "User added successfully.";
            }
        }
    }

    if (isset($_POST['update_user'])) {
        $user_id = (int)$_POST['user_id'];
        $full_name = clean_input($_POST['full_name']);
        $email = clean_input($_POST['email']);
        $phone = clean_input($_POST['phone']);
        $role = $_POST['role'];
        $status = $_POST['status'];

        if (!in_array($role, $roles) || !in_array($status, $statuses)) {
            $error = "Invalid role or status selected.";
        } else {
            $stmt = $pdo->prepare("
                UPDATE users
                SET full_name = ?, email = ?, phone = ?, role = ?, status = ?
                WHERE id = ?
            ");
            $stmt->execute([$full_name, $email, $phone, $role, $status, $user_id]);

            log_action($pdo, $_SESSION['user_id'], "Updated user ID $user_id");
            $success = "User updated successfully.";
        }
    }

    if (isset($_POST['block_user'])) {
        $user_id = (int)$_POST['user_id'];

        if ($user_id === (int)$_SESSION['user_id']) {
            $error = "You cannot block your own account.";
        } else {
            $stmt = $pdo->prepare("UPDATE users SET status = 'blocked' WHERE id = ?");
            $stmt->execute([$user_id]);

            log_action($pdo, $_SESSION['user_id'], "Blocked user ID $user_id");
            $success = "User blocked successfully.";
        }
    }

    if (isset($_POST['delete_user'])) {
        $user_id = (int)$_POST['user_id'];

        if ($user_id === (int)$_SESSION['user_id']) {
            $error = "You cannot delete your own account.";
        } else {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);

            log_action($pdo, $_SESSION['user_id'], "Deleted user ID $user_id");
            $success = "User deleted successfully.";
        }
    }
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <h2 class="section-title mb-4">User Management</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="card card-stat p-4 mb-4">
        <h4>Add New User</h4>
        <p class="text-muted">
            Only Admin can create Security Agency, Vigilante, Village Chief, and Admin accounts.
        </p>

        <form method="POST">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Phone Number</label>
                    <input type="text" name="phone" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Role</label>
                    <select name="role" class="form-control" required>
                        <option value="citizen">Citizen</option>
                        <option value="security_agency">Security Agency</option>
                        <option value="vigilante">Vigilante</option>
                        <option value="village_chief">Village Chief</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="blocked">Blocked</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Temporary Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>

            <button type="submit" name="add_user" class="btn btn-primary">
                Add User
            </button>
        </form>
    </div>

    <div class="card card-stat p-4">
        <h4>Registered Users</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Registered</th>
                        <th width="260">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <form method="POST">
                                <td>
                                    <input type="text" name="full_name" class="form-control"
                                           value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                                </td>

                                <td>
                                    <input type="email" name="email" class="form-control"
                                           value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                </td>

                                <td>
                                    <input type="text" name="phone" class="form-control"
                                           value="<?php echo htmlspecialchars($user['phone']); ?>">
                                </td>

                                <td>
                                    <select name="role" class="form-control">
                                        <option value="admin" <?php if ($user['role'] === 'admin') echo 'selected'; ?>>Admin</option>
                                        <option value="security_agency" <?php if ($user['role'] === 'security_agency') echo 'selected'; ?>>Security Agency</option>
                                        <option value="vigilante" <?php if ($user['role'] === 'vigilante') echo 'selected'; ?>>Vigilante</option>
                                        <option value="village_chief" <?php if ($user['role'] === 'village_chief') echo 'selected'; ?>>Village Chief</option>
                                        <option value="citizen" <?php if ($user['role'] === 'citizen') echo 'selected'; ?>>Citizen</option>
                                    </select>
                                </td>

                                <td>
                                    <select name="status" class="form-control">
                                        <option value="active" <?php if ($user['status'] === 'active') echo 'selected'; ?>>Active</option>
                                        <option value="inactive" <?php if ($user['status'] === 'inactive') echo 'selected'; ?>>Inactive</option>
                                        <option value="blocked" <?php if ($user['status'] === 'blocked') echo 'selected'; ?>>Blocked</option>
                                    </select>
                                </td>

                                <td>
                                    <?php echo date('d M Y', strtotime($user['created_at'])); ?>
                                </td>

                                <td>
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">

                                    <button type="submit" name="update_user" class="btn btn-sm btn-primary mb-1">
                                        Save
                                    </button>

                                    <button type="submit" name="block_user" class="btn btn-sm btn-warning mb-1"
                                            onclick="return confirm('Block this user?');">
                                        Block
                                    </button>

                                    <button type="submit" name="delete_user" class="btn btn-sm btn-danger mb-1"
                                            onclick="return confirm('Delete this user permanently?');">
                                        Delete
                                    </button>
                                </td>
                            </form>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (count($users) === 0): ?>
                        <tr>
                            <td colspan="7" class="text-center">No users found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>