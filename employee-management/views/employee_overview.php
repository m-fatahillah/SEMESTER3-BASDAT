<?php
/**
 * FILE: views/employee_overview.php
 * FUNGSI: Menampilkan ringkasan total karyawan [TUGAS 1.3]
 */
include 'views/header.php';
?>

<h2>Ringkasan Karyawan</h2>
<p style="margin-bottom: 2rem; color: #666;">
    Data ini menggunakan fungsi <code>COUNT()</code>, <code>SUM()</code>, dan <code>AVG()</code>[cite: 1167].
</p>

<div class="dashboard-cards">
    <div class="card">
        <h3>Total Karyawan</h3>
        <div class="number"><?php echo $overview['total_employees']; ?></div>
    </div>
    <div class="card">
        <h3>Total Gaji per Bulan</h3>
        <div class="number">Rp <?php echo number_format($overview['total_monthly_salary'], 0, ',', '.'); ?></div>
    </div>
    <div class="card">
        <h3>Rata-rata Masa Kerja</h3>
        <div class="number"><?php echo $overview['avg_years_service']; ?> tahun</div>
    </div>
</div>

<?php include 'views/footer.php'; ?>