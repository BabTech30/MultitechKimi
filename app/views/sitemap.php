<?php
$lastmod = date('Y-m-d', max(array_map('filemtime', glob(ROOT . '/app/content/*.php'))));
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach (page_registry() as $path => [$type, $key, $priority]): if (in_array($type, ['legal', 'privacy'], true)) continue; ?>
  <url><loc><?= e(url($path)) ?></loc><lastmod><?= $lastmod ?></lastmod><priority><?= number_format($priority, 1) ?></priority></url>
<?php endforeach; ?>
</urlset>
