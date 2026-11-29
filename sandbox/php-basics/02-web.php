<?php
declare(strict_types=1);
$name=trim((string)($_GET['name']??'Студент'));
?><!doctype html><html lang="ru"><meta charset="utf-8"><title>RUDCOIN PHP sandbox</title><body><h1>RUDCOIN</h1><p>Привет, <?=htmlspecialchars($name,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8')?></p></body></html>
