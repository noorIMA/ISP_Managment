<?php
include 'auth_check.php'; 
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'config.php';


        $result = $conn->query("SELECT COUNT(*) AS total_customers FROM customers WHERE is_deleted=0");
        $total_customers = $result->fetch_assoc()['total_customers'] ?? 0;

        $result = $conn->query("
            SELECT COUNT(DISTINCT s.id) AS active_services
            FROM services s
            JOIN customer_services cs ON s.id = cs.service_id
            JOIN customers c ON cs.customer_id = c.id
            WHERE s.is_deleted = 0 AND c.is_deleted = 0
        ");
            $active_services = $result->fetch_assoc()['active_services'] ?? 0;

        $result = $conn->query("
            SELECT 
                SUM(CASE WHEN LOWER(status)='paid' THEN 1 ELSE 0 END) AS paid_invoices,
                SUM(CASE WHEN LOWER(status)!='paid' THEN 1 ELSE 0 END) AS pending_invoices
            FROM invoices
        ");
            $invoices = $result->fetch_assoc();
            $paid_invoices = $invoices['paid_invoices'] ?? 0;
            $pending_invoices = $invoices['pending_invoices'] ?? 0;

            $services_result = $conn->query("
                SELECT s.name,
                    SUM(CASE WHEN LOWER(c.status)='online' THEN 1 ELSE 0 END) AS online_count,
                    SUM(CASE WHEN LOWER(c.status)='offline' THEN 1 ELSE 0 END) AS offline_count
                FROM services s
                LEFT JOIN customer_services cs ON s.id = cs.service_id
                LEFT JOIN customers c ON cs.customer_id = c.id AND c.is_deleted=0
                WHERE s.is_deleted=0
                GROUP BY s.id
            ");

                $service_names = [];
                $online_counts = [];
                $offline_counts = [];
                while ($row = $services_result->fetch_assoc()) {
                    $service_names[] = $row['name'];
                    $online_counts[] = (int)$row['online_count'];
                    $offline_counts[] = (int)$row['offline_count'];
                }

                $services_has_data = !empty(array_filter(array_merge($online_counts, $offline_counts)));
    ?>

<link rel="stylesheet" href="assets/css/dashboard.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

            <div class="main-content">
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="card card-stat">
                            <i class="fas fa-users fa-2x mb-2"></i>
                            <h6>Total Customers</h6>
                            <h3><?= $total_customers ?></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stat">
                            <i class="fas fa-server fa-2x mb-2"></i>
                            <h6>Active Services</h6>
                            <h3><?= $active_services ?></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stat card-red">
                            <i class="fas fa-clock fa-2x mb-2"></i>
                            <h6>Pending Invoices</h6>
                            <h3><?= $pending_invoices ?></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stat card-green">
                            <i class="fas fa-check-circle fa-2x mb-2"></i>
                            <h6>Paid Invoices</h6>
                            <h3><?= $paid_invoices ?></h3>
                        </div>
                    </div>
                </div>

                <div class="row mt-4 g-3">
                    <div class="col-md-6">
                        <div class="card chart-card">
                            <h6>Invoices Distribution</h6>
                            <canvas id="invoicesChart"></canvas>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card chart-card">
                            <h6>Services Distribution (Online vs Offline Customers)</h6>
                            <?php if ($services_has_data): ?>
                                <canvas id="servicesChart"></canvas>
                            <?php else: ?>
                                <p class="text-center text-muted mt-3">No data available for Services</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

<?php include 'includes/footer.php'; ?>

<!-- Chart.js -->
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
            const invoicesData = {
                labels: ['Paid', 'Pending'],
                datasets: [{
                    label: 'Invoices',
                    data: [<?= $paid_invoices ?>, <?= $pending_invoices ?>],
                    backgroundColor: ['#d4af37', '#2b2b2b']
                }]
            };
                new Chart(document.getElementById('invoicesChart'), {
                    type: 'doughnut',
                    data: invoicesData,
                });

            <?php if ($services_has_data): ?>
            const servicesData = {
                labels: <?= json_encode($service_names) ?>,
                datasets: [
                    {
                        label: 'Online Customers',
                        data: <?= json_encode($online_counts) ?>,
                        backgroundColor: '#d4af37'
                    },
                    {
                        label: 'Offline Customers',
                        data: <?= json_encode($offline_counts) ?>,
                        backgroundColor: '#2b2b2b'
                    }
                ]
            };
            new Chart(document.getElementById('servicesChart'), {
                type: 'bar',
                data: servicesData,
                options: {
                    scales: { y: { beginAtZero: true } },
                    responsive: true,
                    plugins: { legend: { position: 'top' } }
                }
            });
            <?php endif; ?>
            </script>


