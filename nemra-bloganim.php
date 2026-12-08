<?php
/* Nemra blog: step-by-step sections with illustrations and app screens (AR + EN). Runs once. */
header('Content-Type: text/plain; charset=utf-8');
$dir = __DIR__; $root = null;
for ($i = 0; $i < 4; $i++) { if (is_file("$dir/app/index.html") && is_file("$dir/api/index.php")) { $root = $dir; break; } $dir = dirname($dir); }
if (!$root) { http_response_code(500); exit("site root not found\n"); }
$old = json_decode('{"blog/blog.css": "177df6af0d3ba798355bdf8fa4ca676948fe4f9fff57eb14661cbcf62c2ca42f", "blog/tanbih-sahb-arabia-bel-nemra.html": "5d4597c268dceccc84ffd7a43062617c9dbc0000eda3cae80ca4da8d537c6775", "blog/en/tanbih-sahb-arabia-bel-nemra.html": "6a1f9070524bb867c5ee2ce7f3e38b276d04d254ab5eb3ab69bcaeb66eaebe2a", "blog/mosa3da-3ala-el-tari2.html": "4965af0241e6e82457dc80782717ba402a493b72a05b4595aa3c1ba13a0e434f", "blog/en/mosa3da-3ala-el-tari2.html": "6a750bc2384a5857b88bbf987a2fbc97bc748c92642206486f786952b261d629", "blog/raqamak-mesh-ala-el-tablouh.html": "58e8732918f6518a78b9a9fbc15c92e70a4962626c039d4d6b9ba68285472967", "blog/en/raqamak-mesh-ala-el-tablouh.html": "e9449f8e50eefa232114f0cc20585dfec25d39c840d5cc7be05ba138dbb78bfd", "blog/lel-banat-mosa3da-3ala-el-tari2.html": "297a5fba3a085b42b952c476a8cb3bfa3c5b3c3f59e7b30db0fc2f7d8203dc3a", "blog/en/lel-banat-mosa3da-3ala-el-tari2.html": "28067f63a8b8fac0637c00f659c209be2051f33f5cac1ef1440420e30e962ca7", "blog/dawayer-as7ab-el-arabiat.html": "c2b3c74c478313f651b51de9f4e9f964ee2bddb8a071d1c85274f381bf4da374", "blog/en/dawayer-as7ab-el-arabiat.html": "43b1ef10287657ff7d764eed4b4a400c7c8b34e2d41d888434077fd2ecb31ad5", "blog/mawa3id-el-seyana-wel-ro5sa.html": "8ba7b539379b5e180184b0048e204c1bcf726a1180a785eae6a9d5810b880978", "blog/en/mawa3id-el-seyana-wel-ro5sa.html": "7f3f62b94d585ce3d3ac928e629d0931f3f2baa2fac94fec5cf603b72046b034", "blog/segel-el-arabia-wa2t-el-bei3.html": "439b4b73e33beb2439b60754961ca3109bacf9de930d05fa5ecb5d1bc986f005", "blog/en/segel-el-arabia-wa2t-el-bei3.html": "7006eef5ff9911a901ff9d2fab004f09f21ae64d5af6af06b1269c46016a5c7f", "blog/khadamat-el-arabiat-el-ariba.html": "16238d33bb023fb85aaa7f3937a9d2168876bf222391323cb660a9e99fed7c8e", "blog/en/khadamat-el-arabiat-el-ariba.html": "c5ec83ad49df4d78e32e46ac944ad6c6e8ad79523dfd82540a8805b49cb69c49", "blog/index.html": "1b54ec91dc63a3e4be794a07de15c64014447b96d61662b7cbcec37d609ef93b", "blog/en/index.html": "8cd9e09b534c292ba5534b7d227a45fa09187c9b96e01d3e0ad137b8b8c6c113"}', true);
function nm($t) { $t = str_replace(["\r\n", "\r"], "\n", $t); return trim(implode("\n", array_map('rtrim', explode("\n", $t)))); }
$bad = [];
foreach ($old as $rel => $sha) { if (!is_file("$root/$rel")) $bad[] = "$rel missing"; elseif (hash('sha256', nm(file_get_contents("$root/$rel"))) !== $sha) $bad[] = "$rel changed on the server"; }
if ($bad) { http_response_code(409); exit("NOTHING CHANGED:\n" . implode("\n", $bad) . "\n"); }
if (!empty($_GET['dry'])) exit("all files match, ready\n");
$src = __DIR__ . '/payload';
$bak = dirname($root) . "/_nemra-backup-bloganim-" . date('Ymd-His'); @mkdir($bak, 0755, true);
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
