<?php
/**
 * Build script for Netlify deployment
 * Generates static HTML files from PHP templates
 */

// Pages to build (source PHP file => output HTML file)
$pages = [
    'index.php' => 'index.html',
];

// Ensure dist folder exists
if (!is_dir('dist')) {
    mkdir('dist', 0755, true);
}

// Build each page
foreach ($pages as $srcFile => $outFile) {
    if (!file_exists($srcFile)) {
        echo "Warning: $srcFile not found, skipping.\n";
        continue;
    }

    $destPath = 'dist/' . $outFile;

    // Clean any previous build
    if (file_exists($destPath)) {
        unlink($destPath);
    }

    // Capture output from PHP file
    ob_start();
    include $srcFile;
    $html = ob_get_clean();

    // Convert PHP links to HTML for static site
    $html = str_replace('.php"', '.html"', $html);
    $html = str_replace(".php'", ".html'", $html);
    $html = str_replace('.php#', '.html#', $html);
    $html = str_replace('.php/', '.html/', $html);

    // Fix Windows paths in src attributes
    $html = str_replace('assets\\', 'assets/', $html);

    // Save to dist folder
    file_put_contents($destPath, $html);
    echo "Built: $outFile\n";
}

// Copy assets folder to dist
function copyDir($src, $dst) {
    if (!is_dir($src)) return;
    if (!is_dir($dst)) mkdir($dst, 0755, true);
    $files = scandir($src);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        $srcPath = "$src/$file";
        $dstPath = "$dst/$file";
        if (is_dir($srcPath)) {
            copyDir($srcPath, $dstPath);
        } else {
            copy($srcPath, $dstPath);
        }
    }
}

copyDir('assets', 'dist/assets');

// Copy index.html to 404.html for Netlify
if (file_exists('dist/index.html')) {
    copy('dist/index.html', 'dist/404.html');
    echo "Built: 404.html\n";
}

echo "\nBuild complete: All pages generated successfully!\n";