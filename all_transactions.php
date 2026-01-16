<?php
$pageTitle = 'Semua Transaksi';
require_once __DIR__ . '/includes/header.php';
requireRole('Auditor');

$conn = getDBConnection();

// Get all transactions (view-only for auditor)
$transactions = $conn->query("SELECT t.*, u.full_name as user_name, c.name as category_name, c.type as category_type 
                              FROM transactions t 
                              JOIN users u ON t.user_id = u.id 
                              JOIN categories c ON t.category_id = c.id 
                              ORDER BY t.transaction_date DESC, t.created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Statistics
$totalTransactions = count($transactions);
$totalIncome = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM transactions t 
                              JOIN categories c ON t.category_id = c.id 
                              WHERE c.type = 'Pemasukan'")->fetch_assoc()['total'];
$totalExpense = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM transactions t 
                               JOIN categories c ON t.category_id = c.id 
                               WHERE c.type = 'Pengeluaran'")->fetch_assoc()['total'];

closeDBConnection($conn);
?>

<div class="row mb-3 mb-md-4">
    <div class="col-12 col-sm-6 col-md-4 mb-3 mb-md-0">
        <div class="stat-card">
            <div class="icon bg-info text-white">
                <i class="bi bi-receipt"></i>
            </div>
            <h5 class="text-muted mb-1">Total Transaksi</h5>
            <h3 class="mb-0"><?php echo $totalTransactions; ?></h3>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-4 mb-3 mb-md-0">
        <div class="stat-card income">
            <div class="icon">
                <i class="bi bi-arrow-down-circle"></i>
            </div>
            <h5 class="text-muted mb-1">Total Pemasukan</h5>
            <h3 class="mb-0"><?php echo formatCurrency($totalIncome); ?></h3>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-4 mb-3 mb-md-0">
        <div class="stat-card expense">
            <div class="icon">
                <i class="bi bi-arrow-up-circle"></i>
            </div>
            <h5 class="text-muted mb-1">Total Pengeluaran</h5>
            <h3 class="mb-0"><?php echo formatCurrency($totalExpense); ?></h3>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-list-check"></i> Daftar Semua Transaksi (View-Only)
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> Sebagai Auditor, Anda hanya dapat melihat data transaksi. Tidak ada tombol untuk menambah, mengedit, atau menghapus.
                </div>
                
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
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($transactions)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">Tidak ada transaksi</td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($transactions as $trans): ?>
                            <tr>
                                <td data-label="Tanggal"><?php echo formatDate($trans['transaction_date']); ?></td>
                                <td data-label="Pengguna"><?php echo htmlspecialchars($trans['user_name']); ?></td>
                                <td data-label="Kategori"><?php echo htmlspecialchars($trans['category_name']); ?></td>
                                <td data-label="Tipe">
                                    <span class="badge <?php echo $trans['category_type'] == 'Pemasukan' ? 'bg-success' : 'bg-danger'; ?>">
                                        <?php echo htmlspecialchars($trans['category_type']); ?>
                                    </span>
                                </td>
                                <td data-label="Jumlah"><?php echo formatCurrency($trans['amount']); ?></td>
                                <td data-label="Deskripsi"><?php echo htmlspecialchars($trans['description'] ?? '-'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

