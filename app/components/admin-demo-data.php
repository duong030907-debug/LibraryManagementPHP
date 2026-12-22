<?php
// Static view fixtures only. No model, database, or user-submitted data is written.
$demoBooks = [
    1 => ['title' => 'How to Win Friends and Influence People', 'author' => 'Dale Carnegie', 'category' => 'Kỹ năng', 'isbn' => '9780671027032', 'publisher' => 'Pocket Books', 'publishYear' => '1998', 'totalCopies' => 8, 'availableCopies' => 7, 'description' => 'Những nguyên tắc giao tiếp và xây dựng quan hệ.'],
    2 => ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'category' => 'Lập trình', 'isbn' => '9780132350884', 'publisher' => 'Prentice Hall', 'publishYear' => '2008', 'totalCopies' => 5, 'availableCopies' => 3, 'description' => 'Các nguyên tắc viết mã nguồn dễ bảo trì.'],
    3 => ['title' => 'Effective Java', 'author' => 'Joshua Bloch', 'category' => 'Lập trình', 'isbn' => '9780134685991', 'publisher' => 'Addison-Wesley', 'publishYear' => '2018', 'totalCopies' => 3, 'availableCopies' => 3, 'description' => 'Hướng dẫn lập trình Java hiệu quả.'],
];
$demoUsers = [
    1 => ['username' => 'minhanh', 'fullName' => 'Nguyễn Minh Anh', 'email' => 'minhanh@example.com', 'role' => 'STUDENT', 'active' => true],
    2 => ['username' => 'hoangnam', 'fullName' => 'Trần Hoàng Nam', 'email' => 'hoangnam@example.com', 'role' => 'STUDENT', 'active' => false],
    3 => ['username' => 'thuthu', 'fullName' => 'Lê Thu Hà', 'email' => 'thuha@example.com', 'role' => 'LIBRARIAN', 'active' => true],
];
$demoRoles = ['STUDENT' => 'Thành viên', 'LIBRARIAN' => 'Thủ thư', 'ADMIN' => 'Quản trị viên'];
$demoDocuments = [
    1 => ['title' => 'Giáo trình cơ sở dữ liệu', 'author' => 'Khoa CNTT', 'documentType' => 'TEXTBOOK', 'fileName' => 'co-so-du-lieu.pdf', 'downloads' => 35, 'description' => 'Kiến thức cơ bản về hệ quản trị cơ sở dữ liệu.'],
    2 => ['title' => 'Báo cáo lập trình web', 'author' => 'Nhóm thực hành', 'documentType' => 'THESIS', 'fileName' => 'bao-cao-web.docx', 'downloads' => 12, 'description' => 'Báo cáo bài tập thực hành.'],
];
$demoDocumentTypes = ['TEXTBOOK' => 'Giáo trình', 'THESIS' => 'Luận văn / Báo cáo', 'OTHER' => 'Khác'];
$demoBorrows = [
    101 => ['user' => 1, 'book' => 1, 'borrowDate' => '2026-12-22', 'dueDate' => '—', 'returnDate' => '—', 'status' => 'PENDING', 'fine' => 0, 'paid' => false, 'notes' => 'Nhận tại quầy thư viện.'],
    102 => ['user' => 3, 'book' => 2, 'borrowDate' => '2026-12-15', 'dueDate' => '2026-12-29', 'returnDate' => '—', 'status' => 'ACTIVE', 'fine' => 0, 'paid' => false, 'notes' => ''],
    103 => ['user' => 1, 'book' => 2, 'borrowDate' => '2026-12-05', 'dueDate' => '2026-12-19', 'returnDate' => '—', 'status' => 'OVERDUE', 'fine' => 6000, 'paid' => false, 'notes' => 'Quá hạn 3 ngày.'],
    104 => ['user' => 2, 'book' => 3, 'borrowDate' => '2026-11-25', 'dueDate' => '2026-12-09', 'returnDate' => '2026-12-12', 'status' => 'RETURNED_LATE', 'fine' => 6000, 'paid' => false, 'notes' => ''],
    105 => ['user' => 1, 'book' => 3, 'borrowDate' => '2026-11-20', 'dueDate' => '2026-12-04', 'returnDate' => '2026-12-02', 'status' => 'RETURNED', 'fine' => 0, 'paid' => false, 'notes' => ''],
];
$demoStatuses = [
    'PENDING' => ['Chờ lấy sách', 'warning'],
    'ACTIVE' => ['Đang mượn', 'primary'],
    'OVERDUE' => ['Quá hạn', 'danger'],
    'RETURNED_LATE' => ['Trả trễ', 'warning'],
    'RETURNED' => ['Đã trả', 'success'],
];
