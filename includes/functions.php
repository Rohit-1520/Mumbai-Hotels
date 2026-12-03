<?php
require_once __DIR__ . '/../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** HTML-escape */
function e($v): string
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    // Empty SITE_URL = relative links, so the site works in any folder (e.g. localhost/HotelMumbai-website/)
    if (SITE_URL === '') return ltrim($path, '/');
    return rtrim(SITE_URL, '/') . '/' . ltrim($path, '/');
}

function inr($n): string
{
    // Indian number format: 1,23,456
    $n = (int)round($n);
    $s = (string)$n;
    if (strlen($s) <= 3) return '₹' . $s;
    $last3 = substr($s, -3);
    $rest = substr($s, 0, -3);
    $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
    return '₹' . $rest . ',' . $last3;
}

function hotels(): array
{
    static $h = null;
    if ($h === null) $h = require __DIR__ . '/../data/hotels.php';
    return $h;
}

function find_hotel(string $slug): ?array
{
    foreach (hotels() as $h) if ($h['slug'] === $slug) return $h;
    return null;
}

function stars(int $n): string
{
    return str_repeat('★', $n);
}

/** Photo block: real image if present, otherwise gradient placeholder */
function hotel_bg(array $h, int $i = 0): string
{
    if (!empty($h['images'][$i])) {
        return "background-image:url('" . e(url('assets/img/hotels/' . $h['images'][$i])) . "')";
    }
    [$a, $b] = $h['colors'];
    return "background:linear-gradient(135deg,$a,$b)";
}

/** Dates helpers */
function valid_date(?string $d): ?string
{
    if (!$d) return null;
    $dt = DateTime::createFromFormat('Y-m-d', $d);
    return ($dt && $dt->format('Y-m-d') === $d) ? $d : null;
}

function default_dates(): array
{
    $in = valid_date($_GET['checkin'] ?? '') ?? date('Y-m-d');
    $out = valid_date($_GET['checkout'] ?? '') ?? date('Y-m-d', strtotime($in . ' +1 day'));
    if ($out <= $in) $out = date('Y-m-d', strtotime($in . ' +1 day'));
    return [$in, $out];
}

function nights(string $in, string $out): int
{
    return max(1, (int)((strtotime($out) - strtotime($in)) / 86400));
}

function nice_date(string $d): string
{
    return date('D, j M', strtotime($d));
}

/** Search / filter */
function filter_hotels(array $f): array
{
    $list = array_filter(hotels(), function ($h) use ($f) {
        if (!empty($f['q'])) {
            $q = mb_strtolower($f['q']);
            $hay = mb_strtolower($h['name'] . ' ' . $h['area'] . ' ' . $h['locality']);
            if (mb_strpos($hay, $q) === false) return false;
        }
        if (!empty($f['near']) && !in_array($f['near'], $h['tags'], true)) return false;
        if (!empty($f['max']) && $h['price'] > (int)$f['max']) return false;
        if (!empty($f['free']) && !in_array('free-cancel', $h['tags'], true)) return false;
        return true;
    });
    $sort = $f['sort'] ?? 'price_asc';
    usort($list, function ($a, $b) use ($sort) {
        switch ($sort) {
            case 'price_desc': return $b['price'] <=> $a['price'];
            case 'airport':    return $a['airport_km'] <=> $b['airport_km'];
            default:           return $a['price'] <=> $b['price'];
        }
    });
    return array_values($list);
}

/** CSRF */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}

function csrf_ok(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

/** Append a row to a CSV in /storage */
function store_row(string $file, array $row): void
{
    $path = __DIR__ . '/../storage/' . $file;
    $new = !file_exists($path);
    $fh = fopen($path, 'a');
    if (!$fh) return;
    if ($new) fputcsv($fh, array_keys($row));
    // prevent spreadsheet formula injection
    $row = array_map(fn($v) => preg_match('/^[=+\-@]/', (string)$v) ? "'" . $v : $v, $row);
    fputcsv($fh, $row);
    fclose($fh);
}

function notify_admin(string $subject, array $data): void
{
    if (!ADMIN_EMAIL) return;
    $body = '';
    foreach ($data as $k => $v) $body .= ucfirst(str_replace('_', ' ', $k)) . ": $v\n";
    @mail(ADMIN_EMAIL, $subject, $body, 'From: ' . CONTACT_EMAIL);
}

function wa_link(string $text = ''): string
{
    return 'https://wa.me/' . CONTACT_WHATSAPP . ($text ? '?text=' . rawurlencode($text) : '');
}
