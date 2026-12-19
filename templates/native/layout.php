<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $escape($pageTitle) ?> · My Diary</title>
<link rel="icon" href="/static/favicon.svg"><link rel="stylesheet" href="/static/css/styles.css"><link rel="stylesheet" href="/static/css/lab.css?v=type4">
<link rel="stylesheet" href="/static/css/diary-date.css">
<script defer src="/static/js/diary-date.js?v=nav3"></script>
</head>
<body><div class="lab-shell">
<header class="lab-header"><div><div class="eyebrow">✳ PERSONAL PLANNER / EST. 2026</div><h1 class="brand-name">My <em>Diary.</em></h1><p class="brand-subtitle">A little more intention. A lot more done.</p></div>
<nav class="lab-nav" aria-label="Template engines"><a href="index.php?view=native" class="<?= $engine === 'native' ? 'current' : '' ?>">Native PHP</a><a href="index.php?view=twig" class="<?= $engine === 'twig' ? 'current' : '' ?>">Twig</a><a href="dashboard.php">Dashboard ↗</a></nav></header>
<section class="template-guide" aria-label="Compare template engines">
  <p>Switch views to see how two template engines display the same tasks. Changes you make in either view appear in both.</p>
  <div class="guide-grid">
    <article class="current">
      <h2>Native PHP</h2>
      <p>PHP code inside HTML builds the task list. The template reuses the form with <code>require</code> and calls <code>htmlspecialchars()</code> to display your text safely.</p>
    </article>
    <article class="">
      <h2>Twig</h2>
      <p>Twig uses blocks to fill a shared layout and escapes HTML automatically. A custom filter turns priority codes like <code>high</code> into labels like “High priority”.</p>
    </article>
  </div>
</section>
<?php if ($flash !== ''): ?><p class="lab-success" role="status"><?= $escape($flash) ?></p><?php endif; ?>
<?= $content /* Готовый HTML из доверенного локального шаблона. */ ?>
<footer class="lab-footer">MADE FOR THE EVERYDAY MOMENTS · ONE DAY AT A TIME ✳</footer>
</div></body></html>
