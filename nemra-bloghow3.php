<?php
/* Nemra blog: step-by-step sections with illustrations and app screens (AR + EN). Runs once. */
header('Content-Type: text/plain; charset=utf-8');
$dir = __DIR__; $root = null;
for ($i = 0; $i < 4; $i++) { if (is_file("$dir/app/index.html") && is_file("$dir/api/index.php")) { $root = $dir; break; } $dir = dirname($dir); }
if (!$root) { http_response_code(500); exit("site root not found\n"); }
$old = json_decode('{"blog/dawayer-as7ab-el-arabiat.html": "5a02714386ad9d591b7c4045ecfe06898698479e00355dd41612f332d04d787b", "blog/en/dawayer-as7ab-el-arabiat.html": "f6f926d0b239b0b724cc606ac9dfa3b75b6305358794e866b08e22d91f9a8d63"}', true);
function nm($t) { $t = str_replace(["\r\n", "\r"], "\n", $t); return trim(implode("\n", array_map('rtrim', explode("\n", $t)))); }
$bad = [];
foreach ($old as $rel => $sha) { if (!is_file("$root/$rel")) $bad[] = "$rel missing"; elseif (hash('sha256', nm(file_get_contents("$root/$rel"))) !== $sha) $bad[] = "$rel changed on the server"; }
if ($bad) { http_response_code(409); exit("NOTHING CHANGED:\n" . implode("\n", $bad) . "\n"); }
if (!empty($_GET['dry'])) exit("all files match, ready\n");
$src = __DIR__ . '/payload';
$bak = dirname($root) . "/_nemra-backup-bloghow3-" . date('Ymd-His'); @mkdir($bak, 0755, true);
$n = 0;
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS));
foreach ($it as $f) {
    $rel = substr($f->getPathname(), strlen($src) + 1); $dst = "$root/$rel";
    if (is_file($dst)) { @mkdir(dirname("$bak/$rel"), 0755, true); copy($dst, "$bak/$rel"); }
    @mkdir(dirname($dst), 0755, true);
    if (!copy($f->getPathname(), $dst)) { http_response_code(500); exit("cannot write $rel (backup in $bak)\n"); }
    $n++;
}
echo "files written: $n\nbackup: $bak\nDONE\n";
$me = __DIR__;
if ($me !== $root) {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($me, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($it as $x) { $x->isDir() ? @rmdir($x->getPathname()) : @unlink($x->getPathname()); }
    @rmdir($me);
}
