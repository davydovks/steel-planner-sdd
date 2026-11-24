<?php

declare(strict_types=1);

/**
 * Исправляет известные ошибки шаблона php-laravel после codegen.
 * Запускать после `npm run codegen:backend`.
 */
$generated = dirname(__DIR__) . '/generated';

foreach (glob($generated . '/Api/*ApiInterface.php') as $file) {
    $code = (string) file_get_contents($file);
    // 400/404/409 дают три одинаковых ApiError в union — PHP rejects duplicate types.
    $code = (string) preg_replace(
        '~(?:(?:\\\\OpenAPI\\\\Server\\\\Model\\\\ApiError)\s*(?:\|\s*)?){2,}~',
        '\\OpenAPI\\Server\\Model\\ApiError',
        $code,
    );
    file_put_contents($file, $code);
}

$errorBlock = <<<'PHP'
        if ($apiResult instanceof \OpenAPI\Server\Model\ApiError) {
            return response()->json(
                $this->serde->serialize($apiResult, format: 'array'),
                in_array($apiResult->code, [400, 404, 409], true) ? $apiResult->code : 400,
            );
        }
PHP;

$generatedErrors = <<<'PHP'
        if ($apiResult instanceof \OpenAPI\Server\Model\ApiError) {
            return response()->json($this->serde->serialize($apiResult, format: 'array'), 400);
        }

        if ($apiResult instanceof \OpenAPI\Server\Model\ApiError) {
            return response()->json($this->serde->serialize($apiResult, format: 'array'), 404);
        }

        if ($apiResult instanceof \OpenAPI\Server\Model\ApiError) {
            return response()->json($this->serde->serialize($apiResult, format: 'array'), 409);
        }
PHP;

foreach (glob($generated . '/Http/Controllers/*Controller.php') as $file) {
    $code = (string) file_get_contents($file);
    $code = str_replace('return response()->abort(500);', 'return abort(500);', $code);
    // Шаблон создаёт три одинаковых instanceof с разными статусами; первый всегда 400.
    $code = str_replace($generatedErrors, $errorBlock, $code);
    file_put_contents($file, $code);
}

foreach (glob($generated . '/Model/*.php') as $file) {
    $code = (string) file_get_contents($file);
    if (str_contains($code, 'public string $tIN,')
        && ! str_contains($code, "serializedName: 'TIN'")) {
        $code = str_replace(
            'public string $tIN,',
            "#[Serde\\Field(serializedName: 'TIN')]\n        public string \$tIN,",
            $code,
        );
        file_put_contents($file, $code);
    }
}

$routesFile = $generated . '/routes.php';
$routes = (string) file_get_contents($routesFile);
$routes = (string) preg_replace_callback(
    '~^Route::(?:GET|POST|PATCH|DELETE)\(.*\);$~m',
    static function (array $matches): string {
        if (str_contains($matches[0], "'/auth/login'")) {
            return $matches[0];
        }

        // Повторный запуск patch-generated.php не должен дублировать middleware.
        $route = (string) preg_replace("~->middleware\('auth:sanctum'\)~", '', $matches[0]);

        return substr($route, 0, -1) . "->middleware('auth:sanctum');";
    },
    $routes,
);
file_put_contents($routesFile, $routes);

echo "Patched generated stubs.\n";
