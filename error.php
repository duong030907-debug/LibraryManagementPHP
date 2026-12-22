<?php
require_once __DIR__ . '/app/page.php';
$status = filter_input(INPUT_GET, 'status', FILTER_VALIDATE_INT);
showError(in_array($status, [403, 404, 500], true) ? $status : 404, '', authCurrentUser());
