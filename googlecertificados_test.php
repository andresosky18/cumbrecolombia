<?php
@ini_set('zlib.output_compression', 'off');
@ini_set('output_buffering', 'off');
if (function_exists('apache_setenv')) {
    @apache_setenv('no-gzip', '1');
}
while (ob_get_level() > 0) ob_end_clean();
ob_implicit_flush(true);

header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('X-Accel-Buffering: no');
header('Content-Encoding: none');

function sse($msg) {
    echo "data: $msg\n\n";
    flush();
    usleep(500000);
}

sse("✅ SSE activo y funcional.");
sse("🧪 Este es un mensaje de prueba.");
sse("✅ Si ves esto en consola, todo funciona correctamente.");
exit;
