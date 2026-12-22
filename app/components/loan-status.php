<?php
[$statusLabel, $statusColor] = !empty($loan['overdue']) ? ['Quá hạn', 'danger'] : ([
    'PENDING' => ['Chưa lấy', 'warning'],
    'ACTIVE' => ['Đang mượn', 'primary'],
    'RETURNED' => ['Đã trả', 'success'],
    'RETURNED_LATE' => ['Trả trễ', 'danger'],
][$loan['status']] ?? ['Không rõ', 'secondary']);
?>
<span class="badge text-bg-<?= $statusColor ?>"><?= $statusLabel ?></span>
