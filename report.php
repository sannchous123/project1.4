<?php
$file = __DIR__ . '/audit_report.pdf';
if (!file_exists($file)) {
    die('Файл отчёта не найден.');
}

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="audit_report.pdf"');
header('Content-Length: ' . filesize($file));
readfile($file);
exit();