<?php
function update_sitemap($slug, $action = 'update') {
    $sitemapFile = __DIR__ . '/../sitemap.xml';
    if (!file_exists($sitemapFile)) return false;

    $doc = new DOMDocument();
    $doc->preserveWhiteSpace = false;
    $doc->formatOutput = true;
    $doc->load($sitemapFile);

    $urlset = $doc->documentElement;
    $nodesToRemove = [];

    $targetLoc = 'https://fdgroup.co.in/blog/' . $slug;

    // Search for existing node
    $urls = $urlset->getElementsByTagName('url');
    foreach ($urls as $url) {
        $locNode = $url->getElementsByTagName('loc')->item(0);
        if ($locNode && $locNode->nodeValue === $targetLoc) {
            $nodesToRemove[] = $url;
        }
    }

    // Remove old nodes if they exist
    foreach ($nodesToRemove as $node) {
        $urlset->removeChild($node);
    }

    // If we are updating/adding, create the new node
    if ($action === 'update') {
        $newUrl = $doc->createElement('url');

        $loc = $doc->createElement('loc', $targetLoc);
        $newUrl->appendChild($loc);

        $lastmod = $doc->createElement('lastmod', date('Y-m-d\TH:i:sP'));
        $newUrl->appendChild($lastmod);

        $changefreq = $doc->createElement('changefreq', 'monthly');
        $newUrl->appendChild($changefreq);

        $priority = $doc->createElement('priority', '0.80');
        $newUrl->appendChild($priority);

        $urlset->appendChild($newUrl);
    }

    $doc->save($sitemapFile);
    return true;
}
?>
