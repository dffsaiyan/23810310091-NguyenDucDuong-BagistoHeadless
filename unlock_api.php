<?php
$dir = 'vendor/bagisto/graphql-api/src/graphql/';
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));

foreach ($files as $file) {
    if ($file->isFile() && $file->getExtension() == 'graphql') {
        $content = file_get_contents($file->getPathname());
        $newContent = preg_replace('/@guard\(with: \["(admin-api|api|customer-api)"\]\)/', '', $content);
        if ($content !== $newContent) {
            file_put_contents($file->getPathname(), $newContent);
            echo "Unlocked: " . $file->getPathname() . "\n";
        }
    }
}
echo "All GraphQL files unlocked successfully.\n";
