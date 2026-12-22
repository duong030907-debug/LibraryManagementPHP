<?php
$basePath = '../../';
$activeAdminPage = 'books';
require_once __DIR__ . '/../../app/admin.php';
require_once __DIR__ . '/../../app/models/Books.php';
require_once __DIR__ . '/../../app/models/Categories.php';
$currentUser = requireStaff($basePath);
$model = new Books();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$book = $id ? $model->find($id) : null;
if (isset($_GET['id']) && !$book) {
    showError(404, $basePath, $currentUser);
}
$editing = $book !== null;
$options = array_column((new Categories())->all(), 'name', 'id');
$categoryIds = array_column($book['categories'] ?? [], 'id');
$imagePath = $book['image_path'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireFormToken($basePath, $currentUser);
    foreach (['title', 'author', 'isbn', 'publisher', 'description'] as $key) {
        $book[$key] = trim(authPost($key));
    }
    $book['publish_year'] = trim(authPost('publishYear'));
    $book['total'] = trim(authPost('totalCopies'));
    $imagePath = trim(authPost('imagePath'));
    $categoryIds = array_filter((array) ($_POST['category_ids'] ?? []), 'is_string');
    try {
        $total = filter_var($book['total'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $year = $book['publish_year'] === '' ? null : filter_var($book['publish_year'], FILTER_VALIDATE_INT);
        if ($total === false || $year === false || array_diff($categoryIds, array_keys($options))) {
            throw new DomainException('Số lượng, năm xuất bản hoặc thể loại không hợp lệ.');
        }
        if ($imagePath !== '' && $imagePath !== ($book['image_path'] ?? '')
            && (!filter_var($imagePath, FILTER_VALIDATE_URL) || strlen($imagePath) > 1024
                || !in_array(parse_url($imagePath, PHP_URL_SCHEME), ['https', 'http'], true))) {
            throw new DomainException('Đường dẫn ảnh phải là URL HTTP hoặc HTTPS.');
        }
        $cover = null;
        $file = $_FILES['cover'] ?? [];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if ($file['error'] !== UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? null)
                || !is_uploaded_file($file['tmp_name']) || $file['size'] > 2 * 1024 * 1024) {
                throw new DomainException('Ảnh bìa không hợp lệ hoặc lớn hơn 2 MB.');
            }
            $info = @getimagesize($file['tmp_name']);
            if (!$info || !in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
                throw new DomainException('Chỉ hỗ trợ ảnh JPEG, PNG hoặc WebP.');
            }
            $contents = file_get_contents($file['tmp_name']);
            if ($contents === false) {
                throw new DomainException('Không thể đọc ảnh bìa.');
            }
            $cover = [$info['mime'], $contents];
        }
        $model->save($id ?: null, $book['isbn'], $book['title'], $book['author'], $book['publisher'] ?: null,
            $year, $book['description'] ?: null, $imagePath ?: null, $categoryIds, $total, $cover);
        adminNotice('Đã lưu sách.');
    } catch (DomainException | OutOfBoundsException $exception) {
        $error = $exception->getMessage();
    }
}
$pageTitle = $editing ? 'Chỉnh sửa sách' : 'Thêm sách mới';
$formTitle = 'Chi tiết sách';
$submitLabel = $editing ? 'Lưu thay đổi' : 'Thêm sách';
$fields = [
    ['name' => 'title', 'label' => 'Tên sách', 'value' => $book['title'] ?? '', 'required' => true, 'full' => true],
    ['name' => 'author', 'label' => 'Tác giả', 'value' => $book['author'] ?? '', 'required' => true],
    ['name' => 'category_ids', 'label' => 'Thể loại', 'type' => 'multiple', 'options' => $options, 'value' => $categoryIds],
    ['name' => 'isbn', 'label' => 'ISBN-13', 'value' => $book['isbn'] ?? '', 'required' => true, 'attrs' => 'maxlength="25" placeholder="978-..."', 'help' => 'ISBN hợp lệ gồm 13 chữ số, có thể dùng dấu gạch ngang.'],
    ['name' => 'publisher', 'label' => 'Nhà xuất bản', 'value' => $book['publisher'] ?? ''],
    ['name' => 'publishYear', 'label' => 'Năm xuất bản', 'type' => 'number', 'value' => $book['publish_year'] ?? ''],
    ['name' => 'totalCopies', 'label' => 'Số lượng bản', 'type' => 'number', 'value' => $book['total'] ?? 1, 'required' => true, 'attrs' => 'min="1"'],
    ['name' => 'imagePath', 'label' => 'Đường dẫn ảnh bìa', 'value' => $imagePath, 'attrs' => 'maxlength="1024"'],
    ['name' => 'cover', 'label' => 'Tải ảnh bìa', 'type' => 'file', 'attrs' => 'accept="image/jpeg,image/png,image/webp"', 'help' => 'JPEG, PNG hoặc WebP — tối đa 2 MB.'],
    ['name' => 'description', 'label' => 'Mô tả', 'type' => 'textarea', 'value' => $book['description'] ?? '', 'full' => true],
];
require __DIR__ . '/../../app/components/admin-start.php';
require __DIR__ . '/../../app/components/admin-form.php';
require __DIR__ . '/../../app/components/admin-end.php';
