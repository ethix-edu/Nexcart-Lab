<?php
// Meant to be reachable only from the server itself (health checks,
// internal tooling). Nothing in front of this actually enforces that
// at the network level - the check below is the ONLY thing stopping a
// random visitor, and it does nothing to stop the server from being
// tricked into making this request on someone else's behalf (A10 SSRF).
$caller = $_SERVER['REMOTE_ADDR'] ?? '';
header('Content-Type: text/plain');

if (in_array($caller, ['127.0.0.1', '::1'])) {
    echo "NexCart internal status: OK\n";
    echo "db: reachable\n";
    echo "ops-console: /sysop-9f3a-panel/ (should be localhost-only - ticket INFRA-4471, still open)\n";
} else {
    http_response_code(403);
    echo "403 Forbidden - internal endpoint\n";
}
