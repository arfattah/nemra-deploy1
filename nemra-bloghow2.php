<?php
/* Nemra blog: step-by-step sections with illustrations and app screens (AR + EN). Runs once. */
header('Content-Type: text/plain; charset=utf-8');
$dir = __DIR__; $root = null;
for ($i = 0; $i < 4; $i++) { if (is_file("$dir/app/index.html") && is_file("$dir/api/index.php")) { $root = $dir; break; } $dir = dirname($dir); }
if (!$root) { http_response_code(500); exit("site root not found\n"); }
$old = json_decode('{"blog/raqamak-mesh-ala-el-tablouh.html": "14a341a8bcd3f69a4662ab71c0ce0b3305c19347efb345c145e7cf8de7928be5", "blog/lel-banat-mosa3da-3ala-el-tari2.html": "9eb70a1607b7a8cdeec6e56a0add859f8fee85842f761cfb4adcadea77bb4d40", "blog/en/raqamak-mesh-ala-el-tablouh.html": "63e279369db45c8ff7cf68496062948135987d7144d963c3ca1e7b07482b8557", "blog/en/lel-banat-mosa3da-3ala-el-tari2.html": "640d140900a2ea54893cbae6c55914ed9c2d10c38d5a91fc5a680970bcf7507e"}', true);
function nm($t) { $t = str_replace(["\r\n", "\r"], "\n", $t); return trim(implode("\n", array_map('rtrim', explode("\n", $t)))); }
$bad = [];
foreach ($old as $rel => $sha) { if (!is_file("$root/$rel")) $bad[] = "$rel missing"; elseif (hash('sha256', nm(file_get_contents("$root/$rel"))) !== $sha) $bad[] = "$rel changed on the server"; }
if ($bad) { http_response_code(409); exit("NOTHING CHANGED:\n" . implode("\n", $bad) . "\n"); }
if (!empty($_GET['dry'])) exit("all files match, ready\n");
$src = __DIR__ . '/payload';
$bak = dirname($root) . "/_nemra-backup-bloghow2-" . date('Ymd-His'); @mkdir($bak, 0755, true);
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
