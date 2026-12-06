<?php
declare(strict_types=1);

$scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$basePath = $scriptDirectory === '/' ? '' : rtrim($scriptDirectory, '/');
header('Location: ' . $basePath . '/html/index.html', true, 302);
exit;
