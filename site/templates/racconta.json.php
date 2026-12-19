<?php
$kirby->response()->code($stato);
$kirby->response()->header('Cache-Control', 'no-store');
echo json_encode($risposta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
