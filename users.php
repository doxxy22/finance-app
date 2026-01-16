<?php
$pageTitle = 'Manajemen Pengguna';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/security_functions.php';
requireRole('Admin');

$conn = getDBConnection();
$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = sanitizeInput($_POST['action'] ?? '');
    
    if ($action == 'create') {
        $fullName = sanitizeInput($_POST['full_name'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $roleId = validateInt($_POST['role_id'] ?? 0);
        
        // Validation
        if (empty($fullName) || !validateStringLength($fullName, 2, 100)) {
            $message = 'Nama lengkap harus 2-100 karakter!';
            $messageType = 'danger';
        } elseif (empty($email) || !validateEmail($email)) {
            $message = 'Format email tidak valid!';
            $messageType = 'danger';
        } elseif (empty($password) || !validatePassword($password)) {
            $message = 'Password minimal 6 karakter!';
            $messageType = 'danger';
        } elseif (!$roleId || $roleId < 1 || $roleId > 3) {
            $message = 'Role tidak valid!';
            $messageType = 'danger';
        } else {
            // Check if email already exists
            $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $checkStmt->bind_param("s", $email);
            $checkStmt->execute();
            if ($checkStmt->get_result()->num_rows > 0) {
                $message = 'Email sudah terdaftar!';
                $messageType = 'danger';
                $checkStmt->close();
            } else {
                $checkStmt->close();
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role_id) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("sssi", $fullName, $email, $hashedPassword, $roleId);
                
                if ($stmt->execute()) {
                    $message = 'Pengguna berhasil ditambahkan!';
                    $messageType = 'success';
                    logSecurityEvent('USER_CREATED', "Email: $email");
                } else {
                    $message = 'Gagal menambahkan pengguna!';
                    $messageType = 'danger';
                }
                $stmt->close();
            }
        }
    } elseif ($action == 'update') {
        $id = validateInt($_POST['id'] ?? 0);
        $fullName = sanitizeInput($_POST['full_name'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $roleId = validateInt($_POST['role_id'] ?? 0);
        $password = $_POST['password'] ?? '';
        
        if (!$id || $id < 1) {
            $message = 'ID tidak valid!';
            $messageType = 'danger';
        } elseif (empty($fullName) || !validateStringLength($fullName, 2, 100)) {
            $message = 'Nama lengkap harus 2-100 karakter!';
            $messageType = 'danger';
        } elseif (empty($email) || !validateEmail($email)) {
            $message = 'Format email tidak valid!';
            $messageType = 'danger';
        } elseif (!$roleId || $roleId < 1 || $roleId > 3) {
            $message = 'Role tidak valid!';
            $messageType = 'danger';
        } else {
            // Check if email exists for other users
            $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
            $checkStmt->bind_param("si", $email, $id);
            $checkStmt->execute();
            if ($checkStmt->get_result()->num_rows > 0) {
                $message = 'Email sudah digunakan pengguna lain!';
                $messageType = 'danger';
                $checkStmt->close();
            } else {
                $checkStmt->close();
                if (!empty($password) && validatePassword($password)) {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, password = ?, role_id = ? WHERE id = ?");
                    $stmt->bind_param("sssii", $fullName, $email, $hashedPassword, $roleId, $id);
                } else {
                    $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, role_id = ? WHERE id = ?");
                    $stmt->bind_param("ssii", $fullName, $email, $roleId, $id);
                }
                
                if ($stmt->execute()) {
                    $message = 'Pengguna berhasil diperbarui!';
                    $messageType = 'success';
                    logSecurityEvent('USER_UPDATED', "ID: $id");
                } else {
                    $message = 'Gagal memperbarui pengguna!';
                    $messageType = 'danger';
                }
                $stmt->close();
            }
        }
    } elseif ($action == 'delete') {
        $id = validateInt($_POST['id'] ?? 0);
        
        if (!$id || $id < 1) {
            $message = 'ID tidak valid!';
            $messageType = 'danger';
        } elseif ($id == getCurrentUserId()) {
            $message = 'Anda tidak dapat menghapus akun sendiri!';
            $messageType = 'danger';
        } else {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $message = 'Pengguna berhasil dihapus!';
                $messageType = 'success';
                logSecurityEvent('USER_DELETED', "ID: $id");
            } else {
                $message = 'Gagal menghapus pengguna!';
                $messageType = 'danger';
            }
            $stmt->close();
        }
    } else {
        $message = 'Aksi tidak valid!';
        $messageType = 'danger';
    }
}

// Get all users
$users = $conn->query("SELECT u.*, r.name as role_name FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Get all roles
$roles = $conn->query("SELECT * FROM roles ORDER BY id")->fetch_all(MYSQLI_ASSOC);

closeDBConnection($conn);
?>

<?php if ($message): ?>
<div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
    <?php echo htmlspecialchars($message); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-people"></i> Daftar Pengguna</span>
                <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#createUserModal">
                    <i class="bi bi-plus-circle"></i> Tambah Pengguna
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($user['role_name']); ?></span></td>
                                <td><?php echo formatDate($user['created_at']); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary" 
                                            onclick="editUser(<?php echo htmlspecialchars(json_encode($user)); ?>)">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <?php if ($user['id'] != getCurrentUserId()): ?>
                                    <button type="button" class="btn btn-sm btn-danger" 
                                            onclick="deleteUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['full_name']); ?>')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="create">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="full_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" name="role_id" required>
                            <option value="">Pilih Role</option>
                            <?php foreach ($roles as $role): ?>
                            <option value="<?php echo $role['id']; ?>"><?php echo htmlspecialchars($role['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" id="edit_user_id">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="full_name" id="edit_full_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="edit_email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password (kosongkan jika tidak diubah)</label>
                        <input type="password" class="form-control" name="password" id="edit_password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" name="role_id" id="edit_role_id" required>
                            <?php foreach ($roles as $role): ?>
                            <option value="<?php echo $role['id']; ?>"><?php echo htmlspecialchars($role['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="delete_user_id">
                    <p>Apakah Anda yakin ingin menghapus pengguna <strong id="delete_user_name"></strong>?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editUser(user) {
    document.getElementById('edit_user_id').value = user.id;
    document.getElementById('edit_full_name').value = user.full_name;
    document.getElementById('edit_email').value = user.email;
    document.getElementById('edit_password').value = '';
    document.getElementById('edit_role_id').value = user.role_id;
    new bootstrap.Modal(document.getElementById('editUserModal')).show();
}

function deleteUser(id, name) {
    document.getElementById('delete_user_id').value = id;
    document.getElementById('delete_user_name').textContent = name;
    new bootstrap.Modal(document.getElementById('deleteUserModal')).show();
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

