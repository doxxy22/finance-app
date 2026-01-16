<?php
$pageTitle = 'Manajemen Anggaran';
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
    
    if ($action == 'update_budget') {
        $categoryId = validateInt($_POST['category_id'] ?? 0);
        $budgetLimit = validateFloat($_POST['budget_limit'] ?? 0, 0, 999999999.99);
        
        if (!$categoryId || $categoryId < 1) {
            $message = 'Kategori tidak valid!';
            $messageType = 'danger';
        } elseif ($budgetLimit === null) {
            $message = 'Batas anggaran tidak valid!';
            $messageType = 'danger';
        } else {
            // Check if user owns this category or it's a system category
            $checkStmt = $conn->prepare("SELECT created_by FROM categories WHERE id = ? LIMIT 1");
            $checkStmt->bind_param("i", $categoryId);
            $checkStmt->execute();
            $check = $checkStmt->get_result()->fetch_assoc();
            $checkStmt->close();
            
            if ($check && ($check['created_by'] == $userId || $check['created_by'] == null)) {
                $stmt = $conn->prepare("UPDATE categories SET budget_limit = ? WHERE id = ?");
                $stmt->bind_param("di", $budgetLimit, $categoryId);
                
                if ($stmt->execute()) {
                    $message = 'Anggaran berhasil diperbarui!';
                    $messageType = 'success';
                } else {
                    $message = 'Gagal memperbarui anggaran!';
                    $messageType = 'danger';
                }
                $stmt->close();
            } else {
                $message = 'Anda tidak memiliki izin untuk mengatur anggaran kategori ini!';
                $messageType = 'danger';
            }
        }
    } else {
        $message = 'Aksi tidak valid!';
        $messageType = 'danger';
    }
}

$currentMonth = date('Y-m');

// Get budget data with spending
$budgetData = $conn->query("SELECT c.id, c.name, c.type, c.budget_limit,
                            COALESCE(SUM(CASE WHEN DATE_FORMAT(t.transaction_date, '%Y-%m') = '$currentMonth' THEN t.amount ELSE 0 END), 0) as spent
                            FROM categories c
                            LEFT JOIN transactions t ON c.id = t.category_id AND t.user_id = $userId
                            WHERE c.type = 'Pengeluaran' AND (c.created_by = $userId OR c.created_by IS NULL)
                            GROUP BY c.id, c.name, c.type, c.budget_limit
                            ORDER BY c.name")->fetch_all(MYSQLI_ASSOC);

// Calculate totals
$totalBudget = array_sum(array_column($budgetData, 'budget_limit'));
$totalSpent = array_sum(array_column($budgetData, 'spent'));
$remaining = $totalBudget - $totalSpent;

closeDBConnection($conn);
?>

<?php if ($message): ?>
<div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
    <?php echo htmlspecialchars($message); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row">
    <div class="col-12 col-md-4 mb-3 mb-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-piggy-bank"></i> Ringkasan Anggaran
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">Total Anggaran</small>
                    <h4><?php echo formatCurrency($totalBudget); ?></h4>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Total Pengeluaran</small>
                    <h4 class="text-danger"><?php echo formatCurrency($totalSpent); ?></h4>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Sisa Anggaran</small>
                    <h4 class="<?php echo $remaining < 0 ? 'text-danger' : 'text-success'; ?>">
                        <?php echo formatCurrency($remaining); ?>
                    </h4>
                </div>
                <?php if ($totalBudget > 0): ?>
                <div class="progress mb-2" style="height: 20px;">
                    <?php 
                    $percentage = ($totalSpent / $totalBudget) * 100;
                    $percentage = min($percentage, 100);
                    $statusClass = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warning' : 'success');
                    ?>
                    <div class="progress-bar bg-<?php echo $statusClass; ?>" 
                         style="width: <?php echo $percentage; ?>%">
                        <?php echo number_format($percentage, 1); ?>%
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-8 mb-3 mb-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-list-check"></i> Detail Anggaran per Kategori
            </div>
            <div class="card-body">
                <?php if (empty($budgetData)): ?>
                <p class="text-muted">Belum ada kategori pengeluaran yang ditetapkan anggarannya.</p>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Anggaran</th>
                                <th>Terpakai</th>
                                <th>Sisa</th>
                                <th>Progress</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($budgetData as $budget): 
                                $remaining = $budget['budget_limit'] - $budget['spent'];
                                $percentage = $budget['budget_limit'] > 0 ? ($budget['spent'] / $budget['budget_limit']) * 100 : 0;
                                $percentage = min($percentage, 100);
                                $statusClass = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warning' : 'success');
                            ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($budget['name']); ?></strong></td>
                                <td><?php echo formatCurrency($budget['budget_limit']); ?></td>
                                <td class="text-danger"><?php echo formatCurrency($budget['spent']); ?></td>
                                <td class="<?php echo $remaining < 0 ? 'text-danger' : 'text-success'; ?>">
                                    <?php echo formatCurrency($remaining); ?>
                                </td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-<?php echo $statusClass; ?>" 
                                             style="width: <?php echo $percentage; ?>%">
                                            <?php echo number_format($percentage, 1); ?>%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary" 
                                            onclick="editBudget(<?php echo $budget['id']; ?>, '<?php echo htmlspecialchars($budget['name']); ?>', <?php echo $budget['budget_limit']; ?>)">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Edit Budget Modal -->
<div class="modal fade" id="editBudgetModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Anggaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="update_budget">
                    <input type="hidden" name="category_id" id="edit_budget_category_id">
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" class="form-control" id="edit_budget_category_name" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Batas Anggaran</label>
                        <input type="number" class="form-control" name="budget_limit" id="edit_budget_limit" min="0" step="0.01" required>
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

<script>
function editBudget(categoryId, categoryName, budgetLimit) {
    document.getElementById('edit_budget_category_id').value = categoryId;
    document.getElementById('edit_budget_category_name').value = categoryName;
    document.getElementById('edit_budget_limit').value = budgetLimit;
    new bootstrap.Modal(document.getElementById('editBudgetModal')).show();
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

