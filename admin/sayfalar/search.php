<?php
declare(strict_types=1);

/** "Ayar ara" dizini — menüdeki arama kutusu ilk odakta bir kez çeker. */
ob_end_clean();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode(ara_dizini(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
exit;
