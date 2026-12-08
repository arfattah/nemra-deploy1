<?php
/* Temporary: returns one public landing-page artwork as base64 text. ?f=name  |  ?done=1 removes this helper. */
header('Content-Type: text/plain; charset=utf-8');
$root = dirname(__DIR__);
if (isset($_GET['done'])) { @unlink(__FILE__); foreach (glob(__DIR__ . '/{,.}*', GLOB_BRACE) as $f) { if (is_file($f)) @unlink($f); }
  $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
  foreach ($it as $f) { $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname()); } @rmdir(__DIR__); exit("removed\n"); }
$f = isset($_GET['f']) ? (string)$_GET['f'] : '';
if (!preg_match('/^[a-z0-9-]{1,40}\.webp$/', $f) || !is_file("$root/nh-assets/art/$f")) { http_response_code(404); exit("no\n"); }
echo 'B64:' . base64_encode(file_get_contents("$root/nh-assets/art/$f")) . ':END';
