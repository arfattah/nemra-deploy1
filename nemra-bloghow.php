<?php
/* Nemra blog: step-by-step sections with illustrations and app screens (AR + EN). Runs once. */
header('Content-Type: text/plain; charset=utf-8');
$dir = __DIR__; $root = null;
for ($i = 0; $i < 4; $i++) { if (is_file("$dir/app/index.html") && is_file("$dir/api/index.php")) { $root = $dir; break; } $dir = dirname($dir); }
if (!$root) { http_response_code(500); exit("site root not found\n"); }
$old = json_decode('{"blog/blog.css": "8a35bbf34cc4de7c659636645eef2329678b0b7adffb206f4d9934b5ddfd4ebb", "blog/tanbih-sahb-arabia-bel-nemra.html": "c40ae20f8ec580aedebfb24945c9448b148ee5a0a1991c513359f203956f059c", "blog/mosa3da-3ala-el-tari2.html": "bc7a54d9f515e3abfdf6e36ebedae1cfba7e3632ab663835ddafa24cef0adcbd", "blog/en/tanbih-sahb-arabia-bel-nemra.html": "e0f867a2fedcd13c3dbc1443132e55da92c706acdd6d86596c3eadc2028f808b", "blog/en/mosa3da-3ala-el-tari2.html": "21a24291d95cc06759683578636ecb46287f7d0da20c41064221e10f2a973353"}', true);
function nm($t) { $t = str_replace(["\r\n", "\r"], "\n", $t); return trim(implode("\n", array_map('rtrim', explode("\n", $t)))); }
$bad = [];
foreach ($old as $rel => $sha) { if (!is_file("$root/$rel")) $bad[] = "$rel missing"; elseif (hash('sha256', nm(file_get_contents("$root/$rel"))) !== $sha) $bad[] = "$rel changed on the server"; }
if ($bad) { http_response_code(409); exit("NOTHING CHANGED:\n" . implode("\n", $bad) . "\n"); }
if (!empty($_GET['dry'])) exit("all files match, ready\n");
$src = __DIR__ . '/payload';
$bak = dirname($root) . "/_nemra-backup-bloghow-" . date('Ymd-His'); @mkdir($bak, 0755, true);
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
