<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';

use Illuminate\Http\Request;

$app = require __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Request::create('/captcha', 'GET');

$response = $kernel->handle($request);

echo "Status: " . $response->getStatusCode() . "\n";
echo "Content-Type: " . $response->headers->get('Content-Type') . "\n";
echo "Content-Length: " . strlen($response->getContent()) . "\n";

if ($response->headers->get('Content-Type') === 'image/png') {
    echo "SUCCESS: Captcha image generated!\n";
} else {
    echo "ERROR: Not an image response\n";
    echo "Response content (first 500 chars):\n";
    echo substr($response->getContent(), 0, 500) . "\n";
}
?>