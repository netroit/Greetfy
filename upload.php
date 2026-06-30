<?php
header('Content-Type: application/json');

// Setting Folder Tujuan (Pastikan folder 'uploads' ini udah lu bikin dan permissionnya 755/777)
$targetDir = "uploads/";

// Pastikan ada file yang dikirim
if (!isset($_FILES['image'])) {
    echo json_encode(['success' => false, 'message' => 'Tidak ada file yang diupload.']);
    exit;
}

$file = $_FILES['image'];

// Validasi Error
if ($file['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'Error upload dari sistem.']);
    exit;
}

// Bikin nama file unik biar nggak bentrok kalau ada yang upload foto dengan nama sama
$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$newFileName = uniqid('img_', true) . '.' . $extension;
$targetFilePath = $targetDir . $newFileName;

// Coba pindahin file dari "tempat sementara" ke folder "uploads/"
if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
    // Dapatkan URL lengkap server lu secara otomatis
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $domain = $_SERVER['HTTP_HOST'];
    $path = dirname($_SERVER['REQUEST_URI']);
    
    // Hasil URL gambar yang udah di-hosting
    $fullUrl = $protocol . "://" . $domain . $path . "/" . $targetFilePath;

    echo json_encode([
        'success' => true,
        'url' => $fullUrl
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal memindahkan file ke folder uploads.']);
}
?>