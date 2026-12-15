<?php
require_once 'config/db.php';
$stmt = $pdo->query("SELECT * FROM programmes ORDER BY programme_code ASC");
$programmes = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="card">
    <h2>Academic Programmes Offered</h2>
    <p>Below are the accredited undergraduate degree programmes administered by the department.</p>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Programme Title</th>
                    <th>Duration</th>
                    <th>Overview</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($programmes as $prog): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($prog['programme_code']); ?></strong></td>
                    <td><?php echo htmlspecialchars($prog['programme_name']); ?></td>
                    <td><?php echo (int)$prog['duration_years']; ?> Years</td>
                    <td><?php echo htmlspecialchars($prog['description']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>