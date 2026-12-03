<?php
/*
 * admin/customers.php - List of registered customers
 */

require_once 'includes/auth-check.php';

// For each customer, also count their orders and how much they spent
$customers = mysqli_fetch_all(mysqli_query($conn,
    "SELECT users.*,
            COUNT(orders.id) AS order_count,
            COALESCE(SUM(CASE WHEN orders.status != 'Cancelled' THEN orders.total END), 0) AS total_spent
     FROM users
     LEFT JOIN orders ON orders.user_id = users.id
     WHERE users.role = 'customer'
     GROUP BY users.id
     ORDER BY users.created_at DESC"
), MYSQLI_ASSOC);

$pageTitle  = 'Customers';
$activePage = 'customers';
include 'includes/admin-header.php';
?>

<div class="card">
    <?php if (empty($customers)): ?>
        <p class="empty-text">No customers have registered yet.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Joined</th>
                        <th>Orders</th>
                        <th class="text-right">Total spent</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td><strong><?= e($customer['full_name']) ?></strong></td>
                            <td><?= e($customer['username']) ?></td>
                            <td><a href="mailto:<?= e($customer['email']) ?>"><?= e($customer['email']) ?></a></td>
                            <td><?= format_date($customer['created_at']) ?></td>
                            <td><?= (int) $customer['order_count'] ?></td>
                            <td class="text-right"><?= format_price($customer['total_spent']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/admin-footer.php'; ?>
