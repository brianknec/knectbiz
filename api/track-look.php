<?php
/**
 * Knect Biz Preview-Page Look Counter Endpoint (Rules 7.1-7.1.6)
 * Hostinger PHP 8+ ready. Logs non-PII preview page looks to a private non-public directory.
 */
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false]);
    exit;
}

// Ignore prefetch / preview requests
$purpose = strtolower((string)($_SERVER['HTTP_SEC_PURPOSE'] ?? $_SERVER['HTTP_X_PURPOSE'] ?? $_SERVER['HTTP_PURPOSE'] ?? ''));
if (str_contains($purpose, 'prefetch') || str_contains($purpose, 'preview')) {
    http_response_code(204);
    exit;
}

// Ignore common bots and crawlers
$ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
if ($ua === '' || preg_match('/bot|crawl|spider|slurp|lighthouse|headless|facebookexternalhit|slackbot|discordbot|twitterbot|linkedinbot|whatsapp|curl|wget|python/i', $ua)) {
    http_response_code(204);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw ?: '{}', true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['ok' => false]);
    exit;
}

$slug = strtolower(trim((string)($data['slug'] ?? '')));
$slug = preg_replace('/[^a-z0-9\/_-]/', '', $slug);
$slug = substr($slug ?: '', 0, 80);

if ($slug === '') {
    http_response_code(400);
    echo json_encode(['ok' => false]);
    exit;
}

$ref = preg_replace('/[^a-z0-9.-]/', '', strtolower(trim((string)($data['ref'] ?? ''))));
$ref = substr($ref ?: '', 0, 80);

// Store logs outside public_html when possible, else in protected private-logs/
$parentPrivate = dirname(__DIR__, 2) . '/knect-private-logs';
$localPrivate  = dirname(__DIR__) . '/private-logs';
$logDir = is_writable(dirname(__DIR__, 2)) ? $parentPrivate : $localPrivate;

if (!is_dir($logDir)) {
    @mkdir($logDir, 0750, true);
}

// Ensure private-logs inside webroot is never web-accessible
if ($logDir === $localPrivate && !file_exists($logDir . '/.htaccess')) {
    @file_put_contents($logDir . '/.htaccess', "Require all denied\nDeny from all\n");
}

$nowUtc = gmdate('Y-m-d\TH:i:s\Z');
$jsonFile = $logDir . '/preview-looks.json';
$csvFile  = $logDir . '/preview-looks.csv';

$fp = @fopen($jsonFile, 'c+');
if ($fp) {
    flock($fp, LOCK_EX);
    $contents = stream_get_contents($fp);
    $stats = json_decode($contents ?: '{}', true);
    if (!is_array($stats)) {
        $stats = [];
    }
    if (!isset($stats[$slug])) {
        $stats[$slug] = [
            'looks' => 0,
            'first_seen_utc' => $nowUtc,
            'last_seen_utc' => $nowUtc,
        ];
    }
    $stats[$slug]['looks'] = (int)$stats[$slug]['looks'] + 1;
    $stats[$slug]['last_seen_utc'] = $nowUtc;

    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($stats, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
}

// Append non-PII timestamped CSV row
$csvExists = file_exists($csvFile);
$cfp = @fopen($csvFile, 'a');
if ($cfp) {
    flock($cfp, LOCK_EX);
    if (!$csvExists) {
        fputcsv($cfp, ['timestamp_utc', 'slug', 'ref_host']);
    }
    fputcsv($cfp, [$nowUtc, $slug, $ref]);
    fflush($cfp);
    flock($cfp, LOCK_UN);
    fclose($cfp);
}

http_response_code(200);
echo json_encode(['ok' => true]);
