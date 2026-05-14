<?php
// 1. Intern ka data fetch karein (Session se ID lekar)
$intern_id_db = $_SESSION['intern_db_id']; // Intern ki primary key ID
$sql_check = "SELECT attendance, status, name FROM intern_applications WHERE id = $intern_id_db";
$res_check = $conn->query($sql_check);
$intern_data = $res_check->fetch_assoc();

$attendance_count = (int)$intern_data['attendance']; //
$is_approved = ($intern_data['status'] === 'approved');
?>

<div class="card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); padding: 25px; border-radius: 20px; text-align: center;">
    <h4 style="color: #fff; margin-bottom: 15px;">Experience Certification</h4>
    
    <!-- Progress Bar -->
    <div style="background: #222; height: 10px; border-radius: 10px; margin-bottom: 20px; overflow: hidden; position: relative;">
        <?php 
            $progress = ($attendance_count / 4) * 100; 
            if($progress > 100) $progress = 100;
        ?>
        <div style="background: linear-gradient(90deg, #0b3d91, #20c997); width: <?php echo $progress; ?>%; height: 100%; transition: 0.5s;"></div>
    </div>
    
    <p style="color: #b0b0b0; font-size: 14px; margin-bottom: 25px;">
        Internship Progress: <strong><?php echo $attendance_count; ?>/4 Weeks</strong> Completed
    </p>

    <?php if ($attendance_count >= 4 && $is_approved): ?>
        <!-- ✅ UNLOCKED: 4 Weeks Complete -->
        <div style="background: rgba(40, 167, 69, 0.1); border: 1px solid #28a745; padding: 15px; border-radius: 12px; margin-bottom: 15px;">
            <p style="color: #28a745; font-size: 13px; margin: 0;"><strong>Congratulations!</strong> Your certificate is now ready.</p>
        </div>
        <a href="generate_certificate.php?id=<?php echo $intern_id_db; ?>" 
           class="btn-primary" 
           style="display: block; text-decoration: none; padding: 12px; border-radius: 8px; font-weight: bold; background: #28a745; color: #fff;">
           <i class="fa-solid fa-file-certificate"></i> Download Certificate
        </a>
    <?php else: ?>
        <!-- 🔒 LOCKED: Completion Required -->
        <button disabled style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #444; background: transparent; color: #666; cursor: not-allowed; display: flex; align-items: center; justify-content: center; gap: 10px;">
            <i class="fa-solid fa-lock"></i> Locked (Complete 4 Weeks)
        </button>
        <p style="font-size: 11px; color: #555; margin-top: 10px;">Certificate will unlock automatically after your 4th-week attendance is marked.</p>
    <?php endif; ?>
</div>