<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';
requireLogin();

$conn = getDBConnection();

if (hasRole('Admin')) {
    // Admin Dashboard
    // Total Users
    $totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
    
    // Total Transactions
    $totalTransactions = $conn->query("SELECT COUNT(*) as total FROM transactions")->fetch_assoc()['total'];
    
    // Total Income (all users)
    $totalIncome = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM transactions t 
                                  JOIN categories c ON t.category_id = c.id 
                                  WHERE c.type = 'Pemasukan'")->fetch_assoc()['total'];
    
    // Total Expense (all users)
    $totalExpense = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM transactions t 
                                   JOIN categories c ON t.category_id = c.id 
                                   WHERE c.type = 'Pengeluaran'")->fetch_assoc()['total'];
    
    // Recent Transactions
    $recentTransactions = $conn->query("SELECT t.*, u.full_name, c.name as category_name, c.type 
                                         FROM transactions t 
                                         JOIN users u ON t.user_id = u.id 
                                         JOIN categories c ON t.category_id = c.id 
                                         ORDER BY t.created_at DESC 
                                         LIMIT 10")->fetch_all(MYSQLI_ASSOC);
    
} elseif (hasRole('User')) {
    // User Dashboard
    $userId = getCurrentUserId();
    
    // Total Income (current month)
    $currentMonth = date('Y-m');
    $totalIncome = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM transactions t 
                                  JOIN categories c ON t.category_id = c.id 
                                  WHERE t.user_id = $userId AND c.type = 'Pemasukan' 
                                  AND DATE_FORMAT(t.transaction_date, '%Y-%m') = '$currentMonth'")->fetch_assoc()['total'];
    
    // Total Expense (current month)
    $totalExpense = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM transactions t 
                                  JOIN categories c ON t.category_id = c.id 
                                  WHERE t.user_id = $userId AND c.type = 'Pengeluaran' 
                                  AND DATE_FORMAT(t.transaction_date, '%Y-%m') = '$currentMonth'")->fetch_assoc()['total'];
    
    // Balance
    $balance = $totalIncome - $totalExpense;
    
    // Get 6 months trend data
    $trendData = [];
    for ($i = 5; $i >= 0; $i--) {
        $month = date('Y-m', strtotime("-$i months"));
        $monthName = date('M Y', strtotime("-$i months"));
        
        $income = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM transactions t 
                                JOIN categories c ON t.category_id = c.id 
                                WHERE t.user_id = $userId AND c.type = 'Pemasukan' 
                                AND DATE_FORMAT(t.transaction_date, '%Y-%m') = '$month'")->fetch_assoc()['total'];
        
        $expense = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM transactions t 
                                 JOIN categories c ON t.category_id = c.id 
                                 WHERE t.user_id = $userId AND c.type = 'Pengeluaran' 
                                 AND DATE_FORMAT(t.transaction_date, '%Y-%m') = '$month'")->fetch_assoc()['total'];
        
        $trendData[] = [
            'month' => $monthName,
            'income' => (float)$income,
            'expense' => (float)$expense
        ];
    }
    
    // Budget Monitoring
    $budgetData = $conn->query("SELECT c.id, c.name, c.budget_limit, 
                                COALESCE(SUM(t.amount), 0) as spent,
                                DATE_FORMAT(t.transaction_date, '%Y-%m') as month
                                FROM categories c
                                LEFT JOIN transactions t ON c.id = t.category_id AND t.user_id = $userId 
                                AND DATE_FORMAT(t.transaction_date, '%Y-%m') = '$currentMonth'
                                WHERE c.type = 'Pengeluaran' AND (c.created_by = $userId OR c.created_by IS NULL)
                                GROUP BY c.id, c.name, c.budget_limit
                                HAVING c.budget_limit > 0")->fetch_all(MYSQLI_ASSOC);
    
    // Recent Transactions
    $recentTransactions = $conn->query("SELECT t.*, c.name as category_name, c.type 
                                         FROM transactions t 
                                         JOIN categories c ON t.category_id = c.id 
                                         WHERE t.user_id = $userId 
                                         ORDER BY t.created_at DESC 
                                         LIMIT 10")->fetch_all(MYSQLI_ASSOC);
    
} elseif (hasRole('Auditor')) {
    // Auditor Dashboard
    $totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
    $totalTransactions = $conn->query("SELECT COUNT(*) as total FROM transactions")->fetch_assoc()['total'];
    $totalIncome = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM transactions t 
                                  JOIN categories c ON t.category_id = c.id 
                                  WHERE c.type = 'Pemasukan'")->fetch_assoc()['total'];
    $totalExpense = $conn->query("SELECT COALESCE(SUM(amount), 0) as total FROM transactions t 
                                   JOIN categories c ON t.category_id = c.id 
                                   WHERE c.type = 'Pengeluaran'")->fetch_assoc()['total'];
}
?>

<div class="row">
    <?php if (hasRole('Admin')): ?>
    <!-- Admin Dashboard -->
    <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-4">
        <div class="stat-card">
            <div class="icon bg-primary text-white">
                <i class="bi bi-people"></i>
            </div>
            <h5 class="text-muted mb-1">Total Pengguna</h5>
            <h3 class="mb-0"><?php echo $totalUsers; ?></h3>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-4">
        <div class="stat-card">
            <div class="icon bg-info text-white">
                <i class="bi bi-receipt"></i>
            </div>
            <h5 class="text-muted mb-1">Total Transaksi</h5>
            <h3 class="mb-0"><?php echo $totalTransactions; ?></h3>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-4">
        <div class="stat-card income">
            <div class="icon">
                <i class="bi bi-arrow-down-circle"></i>
            </div>
            <h5 class="text-muted mb-1">Total Pemasukan</h5>
            <h3 class="mb-0"><?php echo formatCurrency($totalIncome); ?></h3>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-4">
        <div class="stat-card expense">
            <div class="icon">
                <i class="bi bi-arrow-up-circle"></i>
            </div>
            <h5 class="text-muted mb-1">Total Pengeluaran</h5>
            <h3 class="mb-0"><?php echo formatCurrency($totalExpense); ?></h3>
        </div>
    </div>
    
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock-history"></i> Transaksi Terbaru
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
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentTransactions as $trans): ?>
                            <tr>
                                <td data-label="Tanggal"><?php echo formatDate($trans['transaction_date']); ?></td>
                                <td data-label="Pengguna"><?php echo htmlspecialchars($trans['full_name']); ?></td>
                                <td data-label="Kategori"><?php echo htmlspecialchars($trans['category_name']); ?></td>
                                <td data-label="Tipe">
                                    <span class="badge <?php echo $trans['type'] == 'Pemasukan' ? 'bg-success' : 'bg-danger'; ?>">
                                        <?php echo htmlspecialchars($trans['type']); ?>
                                    </span>
                                </td>
                                <td data-label="Jumlah"><?php echo formatCurrency($trans['amount']); ?></td>
                                <td data-label="Deskripsi"><?php echo htmlspecialchars($trans['description'] ?? '-'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <?php elseif (hasRole('User')): ?>
    <!-- User Dashboard -->
    <div class="col-12 col-sm-6 col-md-4 mb-3 mb-md-4">
        <div class="stat-card income">
            <div class="icon">
                <i class="bi bi-arrow-down-circle"></i>
            </div>
            <h5 class="text-muted mb-1">Pemasukan Bulan Ini</h5>
            <h3 class="mb-0"><?php echo formatCurrency($totalIncome); ?></h3>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-4 mb-3 mb-md-4">
        <div class="stat-card expense">
            <div class="icon">
                <i class="bi bi-arrow-up-circle"></i>
            </div>
            <h5 class="text-muted mb-1">Pengeluaran Bulan Ini</h5>
            <h3 class="mb-0"><?php echo formatCurrency($totalExpense); ?></h3>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-4 mb-3 mb-md-4">
        <div class="stat-card balance">
            <div class="icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <h5 class="text-muted mb-1">Saldo</h5>
            <h3 class="mb-0 <?php echo $balance < 0 ? 'text-danger' : 'text-success'; ?>">
                <?php echo formatCurrency($balance); ?>
            </h3>
        </div>
    </div>
    
    <div class="col-12 col-md-8 mb-3 mb-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-graph-up"></i> Tren Keuangan 6 Bulan Terakhir
            </div>
            <div class="card-body">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-4 mb-3 mb-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-piggy-bank"></i> Monitoring Anggaran
            </div>
            <div class="card-body">
                <?php if (empty($budgetData)): ?>
                <p class="text-muted">Belum ada anggaran yang ditetapkan.</p>
                <?php else: ?>
                <?php foreach ($budgetData as $budget): 
                    $percentage = $budget['budget_limit'] > 0 ? ($budget['spent'] / $budget['budget_limit']) * 100 : 0;
                    $percentage = min($percentage, 100);
                    $statusClass = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warning' : 'success');
                ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small><strong><?php echo htmlspecialchars($budget['name']); ?></strong></small>
                        <small><?php echo number_format($percentage, 1); ?>%</small>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-<?php echo $statusClass; ?>" 
                             style="width: <?php echo $percentage; ?>%"></div>
                    </div>
                    <small class="text-muted">
                        <?php echo formatCurrency($budget['spent']); ?> / 
                        <?php echo formatCurrency($budget['budget_limit']); ?>
                    </small>
                    <?php if ($percentage >= 90): ?>
                    <span class="badge bg-danger ms-2">Hampir Habis!</span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clock-history"></i> Transaksi Terbaru
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                                <th>Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentTransactions as $trans): ?>
                            <tr>
                                <td data-label="Tanggal"><?php echo formatDate($trans['transaction_date']); ?></td>
                                <td data-label="Kategori"><?php echo htmlspecialchars($trans['category_name']); ?></td>
                                <td data-label="Tipe">
                                    <span class="badge <?php echo $trans['type'] == 'Pemasukan' ? 'bg-success' : 'bg-danger'; ?>">
                                        <?php echo htmlspecialchars($trans['type']); ?>
                                    </span>
                                </td>
                                <td data-label="Jumlah"><?php echo formatCurrency($trans['amount']); ?></td>
                                <td data-label="Deskripsi"><?php echo htmlspecialchars($trans['description'] ?? '-'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Trend Chart - Responsive
        const trendData = <?php echo json_encode($trendData); ?>;
        const ctx = document.getElementById('trendChart');
        
        // Get parent container width for responsive sizing
        const chartContainer = ctx.closest('.card-body');
        const isMobile = window.innerWidth <= 768;
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: trendData.map(d => d.month),
                datasets: [{
                    label: 'Pemasukan',
                    data: trendData.map(d => d.income),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: isMobile ? 2 : 3
                }, {
                    label: 'Pengeluaran',
                    data: trendData.map(d => d.expense),
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4,
                    fill: true,
                    borderWidth: isMobile ? 2 : 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                aspectRatio: isMobile ? 1.5 : 2,
                plugins: {
                    legend: {
                        position: isMobile ? 'bottom' : 'top',
                        labels: {
                            boxWidth: isMobile ? 12 : 15,
                            padding: isMobile ? 10 : 15,
                            font: {
                                size: isMobile ? 11 : 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        },
                        titleFont: {
                            size: isMobile ? 12 : 14
                        },
                        bodyFont: {
                            size: isMobile ? 11 : 12
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            font: {
                                size: isMobile ? 10 : 12
                            },
                            maxRotation: isMobile ? 45 : 0,
                            minRotation: isMobile ? 45 : 0
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: {
                                size: isMobile ? 10 : 12
                            },
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000).toFixed(1) + 'Jt';
                                } else if (value >= 1000) {
                                    return 'Rp ' + (value / 1000).toFixed(0) + 'Rb';
                                }
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
        
        // Resize chart on window resize
        window.addEventListener('resize', function() {
            if (window.trendChart) {
                window.trendChart.resize();
            }
        });
    </script>
    
    <?php elseif (hasRole('Auditor')): ?>
    <!-- Auditor Dashboard -->
    <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-4">
        <div class="stat-card">
            <div class="icon bg-primary text-white">
                <i class="bi bi-people"></i>
            </div>
            <h5 class="text-muted mb-1">Total Pengguna</h5>
            <h3 class="mb-0"><?php echo $totalUsers; ?></h3>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-4">
        <div class="stat-card">
            <div class="icon bg-info text-white">
                <i class="bi bi-receipt"></i>
            </div>
            <h5 class="text-muted mb-1">Total Transaksi</h5>
            <h3 class="mb-0"><?php echo $totalTransactions; ?></h3>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-4">
        <div class="stat-card income">
            <div class="icon">
                <i class="bi bi-arrow-down-circle"></i>
            </div>
            <h5 class="text-muted mb-1">Total Pemasukan</h5>
            <h3 class="mb-0"><?php echo formatCurrency($totalIncome); ?></h3>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-md-3 mb-3 mb-md-4">
        <div class="stat-card expense">
            <div class="icon">
                <i class="bi bi-arrow-up-circle"></i>
            </div>
            <h5 class="text-muted mb-1">Total Pengeluaran</h5>
            <h3 class="mb-0"><?php echo formatCurrency($totalExpense); ?></h3>
        </div>
    </div>
    
    <div class="col-12">
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Anda memiliki akses view-only. Silakan lihat semua transaksi di menu "Semua Transaksi".
        </div>
    </div>
    <?php endif; ?>
</div>

<?php
closeDBConnection($conn);
require_once __DIR__ . '/includes/footer.php';
?>

