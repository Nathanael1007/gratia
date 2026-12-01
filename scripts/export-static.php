<?php

/**
 * Render all public Laravel Blade routes into static HTML inside dist/
 * using portable relative paths so the site can be hosted on Vercel.
 */

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

$projectDir = dirname(__DIR__);
$outDir = $projectDir . '/dist';
$baseUrl = getenv('STATIC_BASE_URL') ?: 'https://gratia.vercel.app';

require $projectDir . '/vendor/autoload.php';
$app = require $projectDir . '/bootstrap/app.php';

/** @var Kernel $kernel */
$kernel = $app->make(Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

if (!is_dir($outDir)) {
    mkdir($outDir, 0777, true);
}

$routes = [
    '/' => ['file' => 'index.html', 'prefix' => './'],
    '/tentang' => ['file' => 'tentang/index.html', 'prefix' => '../'],
    '/struktur' => ['file' => 'struktur/index.html', 'prefix' => '../'],
    '/prestasi' => ['file' => 'prestasi/index.html', 'prefix' => '../'],
    '/dokumentasi' => ['file' => 'dokumentasi/index.html', 'prefix' => '../'],
    '/sitemap.xml' => ['file' => 'sitemap.xml', 'prefix' => null],
];

foreach ($routes as $uri => $info) {
    config([
        'app.url' => $baseUrl,
        'app.asset_url' => $baseUrl,
    ]);
    URL::forceRootUrl($baseUrl);
    URL::forceScheme('https');

    $request = Request::create($uri, 'GET', [], [], [], [
        'HTTP_HOST' => parse_url($baseUrl, PHP_URL_HOST) ?: 'gratia.vercel.app',
        'HTTPS' => 'on',
    ]);

    $response = $kernel->handle($request);
    if ($response->getStatusCode() !== 200) {
        fwrite(STDERR, "ERROR: Route $uri returned status " . $response->getStatusCode() . "\n");
        exit(1);
    }

    $content = $response->getContent();
    $prefix = $info['prefix'];

    if ($prefix !== null) {
        $pageSlugs = ['tentang', 'struktur', 'prestasi', 'dokumentasi', 'instagram'];
        foreach ($pageSlugs as $slug) {
            $content = str_replace(
                ['href="' . $baseUrl . '/' . $slug . '"', 'href="' . $baseUrl . '/' . $slug . '#'],
                ['href="' . $prefix . $slug . '/"', 'href="' . $prefix . $slug . '/#'],
                $content
            );
        }
        $content = str_replace(
            [
                'href="' . $baseUrl . '"',
                'href="' . $baseUrl . '#kontak"',
                'href="' . $baseUrl . '/"',
                'href="' . $baseUrl . '/images/',
                'src="' . $baseUrl . '/images/',
                'href="' . $baseUrl . '/build/',
                'src="' . $baseUrl . '/build/',
            ],
            [
                'href="' . $prefix . '"',
                'href="' . ($prefix === './' ? '#kontak' : '../#kontak') . '"',
                'href="' . $prefix . '"',
                'href="' . $prefix . 'images/',
                'src="' . $prefix . 'images/',
                'href="' . $prefix . 'build/',
                'src="' . $prefix . 'build/',
            ],
            $content
        );
    }

    $destPath = $outDir . '/' . $info['file'];
    @mkdir(dirname($destPath), 0777, true);
    file_put_contents($destPath, $content);
    $kernel->terminate($request, $response);
    echo "Exported $uri -> dist/{$info['file']}\n";
}

echo "Static HTML export complete.\n";
