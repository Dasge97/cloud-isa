<?php
header('Content-Type: application/json');
header('Cache-Control: no-cache');

// CPU — load average refleja el host porque los contenedores comparten kernel
$load  = sys_getloadavg();
$cpuRaw = file_get_contents('/proc/cpuinfo');
preg_match_all('/^processor/m', $cpuRaw, $matches);
$cores      = max(count($matches[0]), 1);
$cpuPercent = round(($load[0] / $cores) * 100, 2);

// Disco del contenedor (overlay sobre el host)
$diskTotal   = disk_total_space('/');
$diskFree    = disk_free_space('/');
$diskUsed    = $diskTotal - $diskFree;
$diskPercent = round(($diskUsed / $diskTotal) * 100, 2);

http_response_code(200);
echo json_encode([
    'status'        => 'ok',
    'cpu'           => min($cpuPercent, 100),
    'load_1m'       => $load[0],
    'cores'         => $cores,
    'disk_percent'  => $diskPercent,
    'disk_free_gb'  => round($diskFree  / 1073741824, 2),
    'disk_total_gb' => round($diskTotal / 1073741824, 2),
    'timestamp'     => date('c'),
    'hostname'      => gethostname(),
]);
