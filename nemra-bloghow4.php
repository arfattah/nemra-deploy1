<?php
/* Nemra blog: step-by-step sections with illustrations and app screens (AR + EN). Runs once. */
header('Content-Type: text/plain; charset=utf-8');
$dir = __DIR__; $root = null;
for ($i = 0; $i < 4; $i++) { if (is_file("$dir/app/index.html") && is_file("$dir/api/index.php")) { $root = $dir; break; } $dir = dirname($dir); }
if (!$root) { http_response_code(500); exit("site root not found\n"); }
$old = json_decode('{"blog/mawa3id-el-seyana-wel-ro5sa.html": "5c4ce1e3a51337c6b6614fb24881cb37046b866cab9c474ec00813b7f8853fba", "blog/en/mawa3id-el-seyana-wel-ro5sa.html": "8c8c0bb16c725b64927128dd2ab918f4897fd7a998c6ee218abe008939ca28e6", "blog/segel-el-arabia-wa2t-el-bei3.html": "4bddb4bd3ffc32d205c3fe07073b39fc9f99e4062388a560560603f11b73c32a", "blog/en/segel-el-arabia-wa2t-el-bei3.html": "6a92a2ad0c28f8a263d1f509aeb0e8779d487b4e14eb9a56e11dc1310b52e10b"}', true);
function nm($t) { $t = str_replace(["\r\n", "\r"], "\n", $t); return trim(implode("\n", array_map('rtrim', explode("\n", $t)))); }
$bad = [];
foreach ($old as $rel => $sha) { if (!is_file("$root/$rel")) $bad[] = "$rel missing"; elseif (hash('sha256', nm(file_get_contents("$root/$rel"))) !== $sha) $bad[] = "$rel changed on the server"; }
if ($bad) { http_response_code(409); exit("NOTHING CHANGED:\n" . implode("\n", $bad) . "\n"); }
if (!empty($_GET['dry'])) exit("all files match, ready\n");
$src = __DIR__ . '/payload';
$bak = dirname($root) . "/_nemra-backup-bloghow4-" . date('Ymd-His'); @mkdir($bak, 0755, true);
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
