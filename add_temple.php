<?php 
ob_start(); // ป้องกัน header error
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

include 'config.php';
include 'includes/header.php';
include 'includes/navbar.php';

$error = '';
$duplicate = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']);
    $village     = $_POST['village'] ?? '';
    $district    = $_POST['district'] ?? '';
    $province    = $_POST['province'] ?? '';
    $phone       = $_POST['phone'] ?? '';
    $description = $_POST['description'] ?? '';
    $map_embed   = $_POST['map_embed'] ?? '';
    $image       = '';
    $admin_id    = $_SESSION['admin_id'];

    // ตรวจสอบชื่อวัดซ้ำ
    $check = $conn->prepare("SELECT id FROM temples WHERE name = ?");
    $check->bind_param("s", $name);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $duplicate = "ຊື່ວັດ \"" . htmlspecialchars($name) . "\" ມີແລ້ວໃນລະບົບ!";
    } else {
        // ตรวจสอบการอัพโหลดไฟล์ภาพ
        if (!empty($_FILES['image']['name'])) {
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
            $fileExt = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($fileExt, $allowedTypes)) {
                $targetDir = "uploads/";
                if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
                $image = time() . '_' . preg_replace("/[^a-zA-Z0-9_\-\.]/", "", basename($_FILES["image"]["name"]));
                if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetDir . $image)) {
                    $error = "ການອັບໂຫຼດຮູບພາບຜິດພາດ.";
                }
            } else {
                $error = "ຊະນິດຂອງຮູບພາບບໍ່ຖືກຕ້ອງ (ຮຸ່ງໄດ້ແຕ່ jpg, jpeg, png, gif)";
            }
        }

        if (empty($error)) {
            $stmt = $conn->prepare("INSERT INTO temples 
                (name, village, district, province, phone, description, image, map_embed, created_by, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

            $stmt->bind_param("ssssssssi", 
                $name, $village, $district, $province, $phone, $description, $image, $map_embed, $admin_id);

            if ($stmt->execute()) {
                $_SESSION['success'] = 'ເພີ່ມຂໍ້ມູນວັດສຳເລັດ!';
                header("Location: add_temple.php");
                exit;
            } else {
                $error = "ຜິດພາດ: " . $stmt->error;
            }

            $stmt->close();
        }
    }

    $check->close();
}
?>

<!-- ✅ Style -->
<style>
    .form-label { font-weight: 500; color: #6c4e2a; }
    .form-control { font-size: 0.95rem; padding: 0.45rem 0.75rem; }
    .btn { font-size: 0.9rem; padding: 0.5rem 1rem; border-radius: 0.75rem; }
    .form-container { max-width: 720px; margin: auto; }
</style>

<div class="container mt-4 form-container">
    <div class="bg-white shadow-sm rounded p-4">
        <h4 class="mb-3 text-center text-brown">
            <i class="fas fa-plus-circle text-success"></i> ເພີ່ມຂໍ້ມູນວັດໃໝ່
        </h4>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">ຊື່ວັດ <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">ບ້ານ</label>
                    <input type="text" name="village" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">ເມືອງ</label>
                    <input type="text" name="district" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">ແຂວງ</label>
                    <input type="text" name="province" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">ເບີໂທ</label>
                <input type="text" name="phone" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">ປະຫວັດ ແລະ ຄວາມເປັນຂອງວັດ</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">ຮູບວັດ</label>
                <!-- พรีวิวรูป -->
                <img id="preview" src="" alt="ພຣີວິວຮູບ" 
                     style="display:none; max-width:200px; margin-bottom:10px;" 
                     class="img-thumbnail">
                <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
            </div>

            <div class="mb-3">
                <label class="form-label">Google Maps Embed (iframe)</label>
                <textarea name="map_embed" class="form-control" rows="3" placeholder="<iframe ...></iframe>"></textarea>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="list_temple.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> ກັບ
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> ບັນທຶກ
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ✅ SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- ✅ Preview Script -->
<script>
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview');
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        preview.src = "";
        preview.style.display = 'none';
    }
}
</script>

<?php if (isset($_SESSION['success'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'ສຳເລັດ!',
    text: '<?= $_SESSION['success'] ?>',
    timer: 2000,
    showConfirmButton: false
}).then(() => {
    window.location = 'list_temple.php';
});
</script>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (!empty($duplicate)): ?>
<script>
Swal.fire({
    icon: 'warning',
    title: 'ຊື່ວັດຊ້ຳ!',
    text: '<?= $duplicate ?>',
    confirmButtonColor: '#d33',
    confirmButtonText: 'ຕົກລົງ'
});
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
