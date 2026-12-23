<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
$v = time();
$html = file_get_contents(__DIR__ . '/index.html');
echo str_replace(['v=20261223_ent1', 'v=20261223_ux1'], 'v=' . $v, $html);
