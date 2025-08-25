<?php
session_start();
require 'config.php';

// เช็คสิทธิ์แอดมินก่อน
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: list_temple.php");
    exit;
}

// ✅ 1. ดึงข้อมูลวัด
$stmt = $conn->prepare("SELECT image FROM temples WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$temple = $result->fetch_assoc();
$stmt->close();

if ($temple) {
    // ✅ 2. ลบรูปถ้าไม่ใช่ default.jpg
    if (!empty($temple['image']) && $temple['image'] !== 'default.jpg') {
        $imagePath = __DIR__ . "/uploads/" . $temple['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    // ✅ 3. ลบจากฐานข้อมูล
    $stmt = $conn->prepare("DELETE FROM temples WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['success'] = "ລົບຂໍ້ມູນວັດສຳເລັດ!";
} else {
    $_SESSION['error'] = "ບໍ່ພົບຂໍ້ມູນວັດ!";
}

header("Location: list_temple.php");
exit;
