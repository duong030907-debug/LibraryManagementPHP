<?php
$basePath = '../../';
$activeAdminPage = 'books';
require __DIR__ . '/../../app/components/admin-demo-data.php';
$book = $demoBooks[(int) ($_GET['id'] ?? 0)] ?? [];
$editing = !empty($book);
$pageTitle = $editing ? 'Chỉnh sửa sách' : 'Thêm sách mới';
$formTitle = 'Chi tiết sách';
$submitLabel = $editing ? 'Lưu thay đổi' : 'Thêm sách';
$fields = [
    ['name' => 'title', 'label' => 'Tên sách', 'value' => $book['title'] ?? '', 'required' => true, 'full' => true],
    ['name' => 'author', 'label' => 'Tác giả', 'value' => $book['author'] ?? '', 'required' => true],
    ['name' => 'category', 'label' => 'Thể loại', 'value' => $book['category'] ?? ''],
    ['name' => 'isbn', 'label' => 'ISBN-13', 'value' => $book['isbn'] ?? '', 'required' => true, 'attrs' => 'maxlength="25" placeholder="978-..."', 'help' => 'ISBN hợp lệ gồm 13 chữ số, có thể dùng dấu gạch ngang.'],
    ['name' => 'publisher', 'label' => 'Nhà xuất bản', 'value' => $book['publisher'] ?? ''],
    ['name' => 'publishYear', 'label' => 'Năm xuất bản', 'type' => 'number', 'value' => $book['publishYear'] ?? ''],
    ['name' => 'totalCopies', 'label' => 'Số lượng bản', 'type' => 'number', 'value' => $book['totalCopies'] ?? 1, 'required' => true, 'attrs' => 'min="1"'],
    ['name' => 'imagePath', 'label' => 'Đường dẫn ảnh bìa', 'type' => 'url', 'full' => true, 'help' => 'Để trống để dùng bìa mặc định.'],
    ['name' => 'description', 'label' => 'Mô tả', 'type' => 'textarea', 'value' => $book['description'] ?? '', 'full' => true],
];
require __DIR__ . '/../../app/components/admin-start.php';
require __DIR__ . '/../../app/components/admin-form.php';
?>
<?php if ($editing): ?>
    <section class="card shadow-sm mt-3">
        <div class="card-body p-4">
            <h2 class="h5">Ảnh bìa</h2><label for="cover" class="form-label">Chọn ảnh bìa</label><input id="cover" type="file" class="form-control mb-3" accept="image/*"><button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#adminDemoModal"><i class="bi bi-image me-1"></i>Tải ảnh bìa lên</button>
        </div>
    </section>
<?php endif; ?>
<?php require __DIR__ . '/../../app/components/admin-end.php'; ?>