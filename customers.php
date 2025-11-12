<?php 
include 'auth_check.php'; 
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'config.php'; 
?>

<link rel="stylesheet" href="assets/css/customers.css">

<div class="main-content">
    <div class="container-fluid">
        <h2 class="mb-4 fw-bold text-dark">Customers</h2>

        <form method="GET" class="row mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search by name or phone" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <select name="filter_service" class="form-select">
                    <option value="">All Services</option>
                    <?php
                    $services_list = $conn->query("SELECT * FROM services WHERE is_deleted = 0 ORDER BY name ASC");
                    while ($srv = $services_list->fetch_assoc()) {
                        $selected = ($_GET['filter_service'] ?? '') == $srv['id'] ? 'selected' : '';
                        echo "<option value='{$srv['id']}' $selected>{$srv['name']} </option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-search-gold w-100"><i class="fa fa-search"></i> Search</button>
            </div>
        </form>

        <div class="row">
            <?php
            $search = $_GET['search'] ?? '';
            $filter_service = $_GET['filter_service'] ?? '';

            $query = "
                SELECT c.*
                FROM customers c
                LEFT JOIN customer_services cs ON c.id = cs.customer_id
                LEFT JOIN services s ON cs.service_id = s.id
                WHERE c.is_deleted = 0
            ";

            if ($search) {
                $search = $conn->real_escape_string($search);
                $query .= " AND (c.name LIKE '%$search%' OR c.phone LIKE '%$search%')";
            }

            if ($filter_service) {
                $filter_service = intval($filter_service);
                $query .= " AND s.id = $filter_service";
            }

            $query .= " GROUP BY c.id ORDER BY c.id DESC";

            $result = $conn->query($query);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $customer_id = $row['id'];

                    $services_result = $conn->query("
                        SELECT s.name, s.speed 
                        FROM customer_services cs
                        JOIN services s ON cs.service_id = s.id
                        WHERE cs.customer_id = $customer_id
                    ");

                    $services_text = [];
                    while ($srv = $services_result->fetch_assoc()) {
                        $services_text[] = $srv['name'] ;
                    }
                    $services_list_text = implode(", ", $services_text);

                    $statusClass = strtolower($row['status']) === 'online' ? 'status-online' : 'status-offline';
                    $statusText = htmlspecialchars($row['status']);

                    echo "
                    <div class='col-md-4'>
                        <div class='customer-card'>
                            <h5>{$row['name']}</h5>
                            <p><strong>Phone:</strong> {$row['phone']}</p>
                            <p><strong>Services:</strong> $services_list_text</p>
                            <p><strong>Status:</strong> <span class='$statusClass'>$statusText</span></p>
                            <div class='customer-actions'>
                                <a href='view_customer.php?id={$row['id']}' class='btn btn-sm btn-view-gold'><i class='fa fa-eye'></i> View</a>
                                <a href='delete_customer.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this customer?');\"><i class='fa fa-trash'></i> Delete</a>
                            </div>
                        </div>
                    </div>
                    ";
                }
            } else {
                echo "<div class='col-12 text-center text-muted'>No customers found</div>";
            }
            ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
