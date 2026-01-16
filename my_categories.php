<?php
$pageTitle = 'Kategori Saya';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/security_functions.php';
requireRole('User');

$conn = getDBConnection();
$userId = getCurrentUserId();
$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = sanitizeInput($_POST['action'] ?? '');
    
    if ($action == 'create') {
        $name = sanitizeInput($_POST['name'] ?? '');
        $type = sanitizeInput($_POST['type'] ?? '');
        $budgetLimit = validateFloat($_POST['budget_limit'] ?? 0, 0, 999999999.99);
        
        if (empty($name) || !validateStringLength($name, 2, 100)) {
            $message = 'Nama kategori harus 2-100 karakter!';
            $messageType = 'danger';
        } elseif ($type !== 'Pemasukan' && $type !== 'Pengeluaran') {
            $message = 'Tipe kategori tidak valid!';
            $messageType = 'danger';
        } elseif ($budgetLimit === null) {
            $message = 'Batas anggaran tidak valid!';
            $messageType = 'danger';
        } else {
            $stmt = $conn->prepare("INSERT INTO categories (name, type, budget_limit, created_by) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssdi", $name, $type, $budgetLimit, $userId);
            
            if ($stmt->execute()) {
                $message = 'Kategori berhasil ditambahkan!';
                $messageType = 'success';
            } else {
                $message = 'Gagal menambahkan kategori!';
                $messageType = 'danger';
            }
            $stmt->close();
        }
    } elseif ($action == 'update') {
        $id = validateInt($_POST['id'] ?? 0);
        $name = sanitizeInput($_POST['name'] ?? '');
        $type = sanitizeInput($_POST['type'] ?? '');
        $budgetLimit = validateFloat($_POST['budget_limit'] ?? 0, 0, 999999999.99);
        
        if (!$id || $id < 1) {
            $message = 'ID tidak valid!';
            $messageType = 'danger';
        } elseif (empty($name) || !validateStringLength($name, 2, 100)) {
            $message = 'Nama kategori harus 2-100 karakter!';
            $messageType = 'danger';
        } elseif ($type !== 'Pemasukan' && $type !== 'Pengeluaran') {
            $message = 'Tipe kategori tidak valid!';
            $messageType = 'danger';
        } elseif ($budgetLimit === null) {
            $message = 'Batas anggaran tidak valid!';
            $messageType = 'danger';
        } else {
            // Check if user owns this category
            $checkStmt = $conn->prepare("SELECT created_by FROM categories WHERE id = ? LIMIT 1");
            $checkStmt->bind_param("i", $id);
            $checkStmt->execute();
            $check = $checkStmt->get_result()->fetch_assoc();
            $checkStmt->close();
            
            if ($check && ($check['created_by'] == $userId || $check['created_by'] == null)) {
                $stmt = $conn->prepare("UPDATE categories SET name = ?, type = ?, budget_limit = ? WHERE id = ?");
                $stmt->bind_param("ssdi", $name, $type, $budgetLimit, $id);
                
                if ($stmt->execute()) {
                    $message = 'Kategori berhasil diperbarui!';
                    $messageType = 'success';
                } else {
                    $message = 'Gagal memperbarui kategori!';
                    $messageType = 'danger';
                }
                $stmt->close();
            } else {
                $message = 'Anda tidak memiliki izin untuk mengedit kategori ini!';
                $messageType = 'danger';
            }
        }
    } elseif ($action == 'delete') {
        $id = validateInt($_POST['id'] ?? 0);
        
        if (!$id || $id < 1) {
            $message = 'ID tidak valid!';
            $messageType = 'danger';
        } else {
            // Check if user owns this category
            $checkStmt = $conn->prepare("SELECT created_by FROM categories WHERE id = ? LIMIT 1");
            $checkStmt->bind_param("i", $id);
            $checkStmt->execute();
            $check = $checkStmt->get_result()->fetch_assoc();
            $checkStmt->close();
            
            if ($check && ($check['created_by'] == $userId || $check['created_by'] == null)) {
                // Check if category is used in transactions
                $checkTransStmt = $conn->prepare("SELECT COUNT(*) as count FROM transactions WHERE category_id = ? AND user_id = ?");
                $checkTransStmt->bind_param("ii", $id, $userId);
                $checkTransStmt->execute();
                $checkTrans = $checkTransStmt->get_result()->fetch_assoc();
                $checkTransStmt->close();
                
                if ($checkTrans['count'] > 0) {
                    $message = 'Kategori tidak dapat dihapus karena masih digunakan dalam transaksi!';
                    $messageType = 'danger';
                } else {
                    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ? AND (created_by = ? OR created_by IS NULL)");
                    $stmt->bind_param("ii", $id, $userId);
                    
                    if ($stmt->execute()) {
                        $message = 'Kategori berhasil dihapus!';
                        $messageType = 'success';
                    } else {
                        $message = 'Gagal menghapus kategori!';
                        $messageType = 'danger';
                    }
                    $stmt->close();
                }
            } else {
                $message = 'Anda tidak memiliki izin untuk menghapus kategori ini!';
                $messageType = 'danger';
            }
        }
    } else {
        $message = 'Aksi tidak valid!';
        $messageType = 'danger';
    }
}

// Get user's categories and system categories
$categories = $conn->query("SELECT c.*, 
                            (SELECT COUNT(*) FROM transactions WHERE category_id = c.id AND user_id = $userId) as transaction_count
                            FROM categories c 
                            WHERE c.created_by = $userId OR c.created_by IS NULL
                            ORDER BY c.type, c.name")->fetch_all(MYSQLI_ASSOC);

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
                <span><i class="bi bi-tag"></i> Kategori Saya</span>
                <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
                    <i class="bi bi-plus-circle"></i> Tambah Kategori
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Tipe</th>
                                <th>Batas Anggaran</th>
                                <th>Digunakan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($category['name']); ?></td>
                                <td>
                                    <span class="badge <?php echo $category['type'] == 'Pemasukan' ? 'bg-success' : 'bg-danger'; ?>">
                                        <?php echo htmlspecialchars($category['type']); ?>
                                    </span>
                                </td>
                                <td><?php echo $category['budget_limit'] > 0 ? formatCurrency($category['budget_limit']) : '-'; ?></td>
                                <td><?php echo $category['transaction_count']; ?> transaksi</td>
                                <td>
                                    <?php if ($category['created_by'] == $userId || $category['created_by'] == null): ?>
                                    <button type="button" class="btn btn-sm btn-primary" 
                                            onclick="editCategory(<?php echo htmlspecialchars(json_encode($category)); ?>)">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <?php if ($category['transaction_count'] == 0): ?>
                                    <button type="button" class="btn btn-sm btn-danger" 
                                            onclick="deleteCategory(<?php echo $category['id']; ?>, '<?php echo htmlspecialchars($category['name']); ?>')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                    <?php endif; ?>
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

<!-- Create Category Modal -->
<div class="modal fade" id="createCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Kategori Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="create">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe</label>
                        <select class="form-select" name="type" required>
                            <option value="">Pilih Tipe</option>
                            <option value="Pemasukan">Pemasukan</option>
                            <option value="Pengeluaran">Pengeluaran</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Batas Anggaran (opsional)</label>
                        <input type="number" class="form-control" name="budget_limit" min="0" step="0.01" value="0">
                        <small class="text-muted">Hanya untuk kategori Pengeluaran</small>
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

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" id="edit_category_id">
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" class="form-control" name="name" id="edit_category_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe</label>
                        <select class="form-select" name="type" id="edit_category_type" required>
                            <option value="Pemasukan">Pemasukan</option>
                            <option value="Pengeluaran">Pengeluaran</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Batas Anggaran</label>
                        <input type="number" class="form-control" name="budget_limit" id="edit_category_budget" min="0" step="0.01">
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
<div class="modal fade" id="deleteCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="delete_category_id">
                    <p>Apakah Anda yakin ingin menghapus kategori <strong id="delete_category_name"></strong>?</p>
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
function editCategory(category) {
    document.getElementById('edit_category_id').value = category.id;
    document.getElementById('edit_category_name').value = category.name;
    document.getElementById('edit_category_type').value = category.type;
    document.getElementById('edit_category_budget').value = category.budget_limit;
    new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
}

function deleteCategory(id, name) {
    document.getElementById('delete_category_id').value = id;
    document.getElementById('delete_category_name').textContent = name;
    new bootstrap.Modal(document.getElementById('deleteCategoryModal')).show();
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

