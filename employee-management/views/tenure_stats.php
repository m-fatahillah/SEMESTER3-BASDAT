<?php

include 'views/header.php';
?>

<h2>Statistik Karyawan Berdasarkan Masa Kerja</h2>
<p style="margin-bottom: 2rem; color: #666;">
    Data ini menggunakan fungsi <code>COUNT()</code> dan <code>CASE WHEN</code>[cite: 1165].
</p>

<table class="data-table">
    <thead>
        <tr>
            <th>Level Pengalaman</th>
            <th>Jumlah Karyawan</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($stats->rowCount() > 0): ?>
            <?php while ($row = $stats->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($row['experience_level']); ?></strong></td>
                    <td style="text-align: center;">
                        <span style="padding: 0.25rem 0.75rem; background: #667eea; color: white; border-radius: 20px;">
                            <?php echo $row['total_employees']; ?>
                        </span>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="2" style="text-align: center;">Tidak ada data.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'views/footer.php'; ?>