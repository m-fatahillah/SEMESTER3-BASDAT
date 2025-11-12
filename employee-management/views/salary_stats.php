<?php

include 'views/header.php';
?>

<h2>Statistik Gaji per Departemen</h2>
<p style="margin-bottom: 2rem; color: #666;">
    Data ini menggunakan fungsi agregat <code>AVG()</code>, <code>MAX()</code>, dan <code>MIN()</code>[cite: 1162].
</p>

<table class="data-table">
    <thead>
        <tr>
            <th>Departemen</th>
            <th>Gaji Rata-rata</th>
            <th>Gaji Tertinggi</th>
            <th>Gaji Terendah</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($stats->rowCount() > 0): ?>
            <?php while ($row = $stats->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($row['department']); ?></strong></td>
                    <td>Rp <?php echo number_format($row['avg_salary'], 0, ',', '.'); ?></td>
                    <td>Rp <?php echo number_format($row['max_salary'], 0, ',', '.'); ?></td>
                    <td>Rp <?php echo number_format($row['min_salary'], 0, ',', '.'); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" style="text-align: center;">Tidak ada data.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'views/footer.php'; ?>