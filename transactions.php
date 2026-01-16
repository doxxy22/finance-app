<?php
$pageTitle = 'Manajemen Transaksi';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/security_functions.php';
requireRole('Admin');

$conn = getDBConnection();
$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once __DIR__ . '/includes/security_functions.php';
    $action = sanitizeInput($_POST['action'] ?? '');
    
    if ($action == 'create') {
        $userId = validateInt($_POST['user_id'] ?? 0);
        $categoryId = validateInt($_POST['category_id'] ?? 0);
        $amount = validateFloat($_POST['amount'] ?? 0, 0.01, 999999999.99);
        $description = sanitizeInput($_POST['description'] ?? '');
        $transactionDate = sanitizeInput($_POST['transaction_date'] ?? '');
        
        if (!$userId || $userId < 1) {
            $message = 'User tidak valid!';
            $messageType = 'danger';
        } elseif (!$categoryId || $categoryId < 1) {
            $message = 'Kategori tidak valid!';
            $messageType = 'danger';
        } elseif (!$amount || $amount <= 0) {
            $message = 'Jumlah harus lebih dari 0!';
            $messageType = 'danger';
        } elseif (empty($transactionDate) || !validateDate($transactionDate)) {
            $message = 'Tanggal tidak valid!';
            $messageType = 'danger';
        } elseif (!empty($description) && !validateStringLength($description, 0, 1000)) {
            $message = 'Deskripsi terlalu panjang (maks 1000 karakter)!';
            $messageType = 'danger';
        } else {
            $stmt = $conn->prepare("INSERT INTO transactions (user_id, category_id, amount, description, transaction_date) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iidss", $userId, $categoryId, $amount, $description, $transactionDate);
            
            if ($stmt->execute()) {
                $message = 'Transaksi berhasil ditambahkan!';
                $messageType = 'success';
                logSecurityEvent('TRANSACTION_CREATED', "User: $userId, Amount: $amount");
            } else {
                $message = 'Gagal menambahkan transaksi!';
                $messageType = 'danger';
            }
            $stmt->close();
        }
    } elseif ($action == 'update') {
        $id = validateInt($_POST['id'] ?? 0);
        $userId = validateInt($_POST['user_id'] ?? 0);
        $categoryId = validateInt($_POST['category_id'] ?? 0);
        $amount = validateFloat($_POST['amount'] ?? 0, 0.01, 999999999.99);
        $description = sanitizeInput($_POST['description'] ?? '');
        $transactionDate = sanitizeInput($_POST['transaction_date'] ?? '');
        
        if (!$id || $id < 1) {
            $message = 'ID tidak valid!';
            $messageType = 'danger';
        } elseif (!$userId || $userId < 1) {
            $message = 'User tidak valid!';
            $messageType = 'danger';
        } elseif (!$categoryId || $categoryId < 1) {
            $message = 'Kategori tidak valid!';
            $messageType = 'danger';
        } elseif (!$amount || $amount <= 0) {
            $message = 'Jumlah harus lebih dari 0!';
            $messageType = 'danger';
        } elseif (empty($transactionDate) || !validateDate($transactionDate)) {
            $message = 'Tanggal tidak valid!';
            $messageType = 'danger';
        } elseif (!empty($description) && !validateStringLength($description, 0, 1000)) {
            $message = 'Deskripsi terlalu panjang (maks 1000 karakter)!';
            $messageType = 'danger';
        } else {
            $stmt = $conn->prepare("UPDATE transactions SET user_id = ?, category_id = ?, amount = ?, description = ?, transaction_date = ? WHERE id = ?");
            $stmt->bind_param("iidssi", $userId, $categoryId, $amount, $description, $transactionDate, $id);
            
            if ($stmt->execute()) {
                $message = 'Transaksi berhasil diperbarui!';
                $messageType = 'success';
                logSecurityEvent('TRANSACTION_UPDATED', "ID: $id");
            } else {
                $message = 'Gagal memperbarui transaksi!';
                $messageType = 'danger';
            }
            $stmt->close();
        }
    } elseif ($action == 'delete') {
        $id = validateInt($_POST['id'] ?? 0);
        
        if (!$id || $id < 1) {
            $message = 'ID tidak valid!';
            $messageType = 'danger';
        } else {
            $stmt = $conn->prepare("DELETE FROM transactions WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $message = 'Transaksi berhasil dihapus!';
                $messageType = 'success';
                logSecurityEvent('TRANSACTION_DELETED', "ID: $id");
            } else {
                $message = 'Gagal menghapus transaksi!';
                $messageType = 'danger';
            }
            $stmt->close();
        }
    } else {
        $message = 'Aksi tidak valid!';
        $messageType = 'danger';
    }
}

// Get all transactions
$transactions = $conn->query("SELECT t.*, u.full_name as user_name, c.name as category_name, c.type as category_type 
                              FROM transactions t 
                              JOIN users u ON t.user_id = u.id 
                              JOIN categories c ON t.category_id = c.id 
                              ORDER BY t.transaction_date DESC, t.created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Get all users
$users = $conn->query("SELECT * FROM users ORDER BY full_name")->fetch_all(MYSQLI_ASSOC);

// Get all categories
$categories = $conn->query("SELECT * FROM categories ORDER BY type, name")->fetch_all(MYSQLI_ASSOC);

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
                <span><i class="bi bi-arrow-left-right"></i> Daftar Transaksi</span>
                <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#createTransactionModal">
                    <i class="bi bi-plus-circle"></i> Tambah Transaksi
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Pengguna</th>
                                <th>Kategori</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $trans): ?>
                            <tr>
                                <td><?php echo formatDate($trans['transaction_date']); ?></td>
                                <td><?php echo htmlspecialchars($trans['user_name']); ?></td>
                                <td><?php echo htmlspecialchars($trans['category_name']); ?></td>
                                <td>
                                    <span class="badge <?php echo $trans['category_type'] == 'Pemasukan' ? 'bg-success' : 'bg-danger'; ?>">
                                        <?php echo htmlspecialchars($trans['category_type']); ?>
                                    </span>
                                </td>
                                <td><?php echo formatCurrency($trans['amount']); ?></td>
                                <td><?php echo htmlspecialchars($trans['description'] ?? '-'); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary" 
                                            onclick="editTransaction(<?php echo htmlspecialchars(json_encode($trans)); ?>)">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger" 
                                            onclick="deleteTransaction(<?php echo $trans['id']; ?>)">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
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

<!-- Create Transaction Modal -->
<div class="modal fade" id="createTransactionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Transaksi Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="create">
                    <div class="mb-3">
                        <label class="form-label">Pengguna</label>
                        <select class="form-select" name="user_id" required>
                            <option value="">Pilih Pengguna</option>
                            <?php foreach ($users as $user): ?>
                            <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['full_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" name="category_id" required id="create_category_id">
                            <option value="">Pilih Kategori</option>
                            <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" data-type="<?php echo $category['type']; ?>">
                                <?php echo htmlspecialchars($category['name']); ?> (<?php echo $category['type']; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" class="form-control" name="amount" min="0" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" class="form-control" name="transaction_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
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

<!-- Edit Transaction Modal -->
<div class="modal fade" id="editTransactionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" id="edit_transaction_id">
                    <div class="mb-3">
                        <label class="form-label">Pengguna</label>
                        <select class="form-select" name="user_id" id="edit_user_id" required>
                            <?php foreach ($users as $user): ?>
                            <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['full_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" name="category_id" id="edit_category_id" required>
                            <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>">
                                <?php echo htmlspecialchars($category['name']); ?> (<?php echo $category['type']; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" class="form-control" name="amount" id="edit_amount" min="0" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" class="form-control" name="transaction_date" id="edit_transaction_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" id="edit_description" rows="3"></textarea>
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
<div class="modal fade" id="deleteTransactionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="delete_transaction_id">
                    <p>Apakah Anda yakin ingin menghapus transaksi ini?</p>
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
function editTransaction(transaction) {
    document.getElementById('edit_transaction_id').value = transaction.id;
    document.getElementById('edit_user_id').value = transaction.user_id;
    document.getElementById('edit_category_id').value = transaction.category_id;
    document.getElementById('edit_amount').value = transaction.amount;
    document.getElementById('edit_transaction_date').value = transaction.transaction_date;
    document.getElementById('edit_description').value = transaction.description || '';
    new bootstrap.Modal(document.getElementById('editTransactionModal')).show();
}

function deleteTransaction(id) {
    document.getElementById('delete_transaction_id').value = id;
    new bootstrap.Modal(document.getElementById('deleteTransactionModal')).show();
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

