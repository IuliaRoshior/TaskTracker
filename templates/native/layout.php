<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $escape($pageTitle) ?> · My Diary</title>
<link rel="icon" href="/static/favicon.svg"><link rel="stylesheet" href="/static/css/styles.css"><link rel="stylesheet" href="/static/css/lab.css">
</head>
<body><div class="lab-shell">
<header class="lab-header"><div><div class="eyebrow">✳ PERSONAL PLANNER / EST. 2026</div><h1 class="brand-name">My <em>Diary.</em></h1><p class="brand-subtitle">A little more intention. A lot more done.</p></div>
<nav class="lab-nav" aria-label="Template engines"><a href="index.php?view=native" class="<?= $engine === 'native' ? 'current' : '' ?>">Native PHP</a><a href="index.php?view=twig" class="<?= $engine === 'twig' ? 'current' : '' ?>">Twig</a><a href="dashboard.php">Dashboard ↗</a></nav></header>
<?php if ($flash !== ''): ?><p class="lab-success" role="status"><?= $escape($flash) ?></p><?php endif; ?>
<?= $content /* Готовый HTML из доверенного локального шаблона. */ ?>
<footer class="lab-footer">MADE FOR THE EVERYDAY MOMENTS · ONE DAY AT A TIME ✳</footer>
</div></body></html>
