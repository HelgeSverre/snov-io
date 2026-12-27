<?php

declare(strict_types=1);

use Illuminate\Support\Str;

require './vendor/autoload.php';

$jsonFile = $argv[1] ?? 'api.json';
$jsonData = file_get_contents($jsonFile);

if ($jsonData === false) {
    fwrite(STDERR, "Could not read {$jsonFile}\n");
    exit(1);
}

/** @var array<int, array<string, mixed>> $endpoints */
$endpoints = json_decode($jsonData, true, 512, JSON_THROW_ON_ERROR);

$target = $argv[2] ?? 'src';

/**
 * Recursively delete generated PHP files inside a directory while keeping the directory itself.
 */
function cleanGeneratedDirectory(string $directory): void
{
    if (! is_dir($directory)) {
        mkdir($directory, 0755, true);

        return;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );

    foreach ($iterator as $item) {
        if ($item->isDir()) {
            @rmdir($item->getPathname());
        } elseif ($item->getExtension() === 'php') {
            unlink($item->getPathname());
        }
    }
}

/**
 * Sanitize a string for safe inclusion inside a PHPDoc comment.
 */
function sanitizeDocText(string $text): string
{
    return (string) Str::of($text)
        ->replace('*/', '* /')
        ->squish();
}

/**
 * Convert an endpoint title into a clean camelCase method name.
 */
function endpointMethodName(string $title): string
{
    $cleaned = (string) Str::of($title)
        ->remove(['’', "'", '.'])
        ->replace(['/', '-', '(', ')', '&'], ' ')
        ->squish();

    return (string) Str::of($cleaned)->camel();
}

/**
 * Convert a raw parameter name into a clean camelCase PHP variable name.
 */
function parameterVariableName(string $name): string
{
    return (string) Str::of($name)->before('[')->before('.')->trim()->camel();
}

/**
 * Convert a raw parameter name into its wire payload key.
 */
function parameterWireKey(string $name): string
{
    return (string) Str::of($name)->before('[')->before('.')->trim();
}

/**
 * Collect property names reserved by Saloon's Request base class and HasJsonBody trait.
 *
 * @return array<int, string>
 */
function reservedRequestProperties(): array
{
    $props = [];

    foreach ([Saloon\Http\Request::class, Saloon\Traits\Body\HasJsonBody::class] as $class) {
        foreach ((new ReflectionClass($class))->getProperties() as $property) {
            $props[] = $property->getName();
        }
    }

    return array_values(array_unique($props));
}

cleanGeneratedDirectory("{$target}/Requests");
cleanGeneratedDirectory("{$target}/Resources");

$reservedProps = reservedRequestProperties();
$seenRequestClasses = [];

// Generate Request classes
foreach ($endpoints as $endpoint) {
    $methodName = endpointMethodName((string) $endpoint['title']);
    $className = ucfirst($methodName).'Request';
    $method = strtoupper((string) $endpoint['method']);
    $url = (string) $endpoint['endpoint'];
    $path = str_replace('https://api.snov.io', '', $url);
    $resource = (string) Str::of((string) $endpoint['group'])->camel()->ucfirst();
    $pathParameters = $endpoint['pathParameters'] ?? [];
    $inputParameters = $endpoint['inputParameters'] ?? [];
    $deprecated = (bool) ($endpoint['deprecated'] ?? false);
    $sunset = $endpoint['sunset'] ?? null;

    $fqcn = "{$resource}\\{$className}";
    if (isset($seenRequestClasses[$fqcn])) {
        throw new RuntimeException("Duplicate generated request class: {$fqcn} ({$method} {$path})");
    }
    $seenRequestClasses[$fqcn] = true;

    $hasBody = $method !== 'GET' && count($inputParameters) > 0;

    // Build sorted imports
    $imports = [
        'Saloon\\Enums\\Method',
        'Saloon\\Http\\Request',
    ];

    if ($hasBody) {
        $imports[] = 'Saloon\\Contracts\\Body\\HasBody';
        $imports[] = 'Saloon\\Traits\\Body\\HasJsonBody';
    }

    sort($imports);

    $classContent = "<?php\n\n";
    $classContent .= trim("namespace HelgeSverre\\Snov\\Requests\\{$resource}", '\\').";\n\n";

    foreach ($imports as $import) {
        $classContent .= "use {$import};\n";
    }

    $classContent .= "\n";

    if ($deprecated) {
        $sunsetNote = $sunset ? " Scheduled for removal on {$sunset}." : '';
        $classContent .= "/**\n * @deprecated This endpoint is deprecated by Snov.io.{$sunsetNote}\n */\n";
    }

    $implements = $hasBody ? ' implements HasBody' : '';
    $classContent .= "class {$className} extends Request{$implements}\n{\n";

    if ($hasBody) {
        $classContent .= "    use HasJsonBody;\n\n";
    }

    $classContent .= "    protected Method \$method = Method::{$method};\n\n";

    // Constructor DocBlock
    $allParams = [];
    foreach ($pathParameters as $param) {
        $var = parameterVariableName((string) $param['name']);
        $collides = in_array($var, $reservedProps, true);
        $allParams[] = [
            'var' => $var,
            'prop' => $collides ? "{$var}Param" : $var,
            'collides' => $collides,
            'type' => 'string|int',
            'description' => sanitizeDocText((string) ($param['description'] ?? '')),
            'required' => true,
        ];
    }
    foreach ($inputParameters as $param) {
        $var = parameterVariableName((string) $param['name']);
        $collides = in_array($var, $reservedProps, true);
        $allParams[] = [
            'var' => $var,
            'prop' => $collides ? "{$var}Param" : $var,
            'collides' => $collides,
            'type' => 'mixed',
            'description' => sanitizeDocText((string) ($param['description'] ?? '')),
            'required' => false,
        ];
    }

    // Declare non-promoted properties for parameters that collide with Saloon Request properties
    foreach ($allParams as $param) {
        if ($param['collides']) {
            $classContent .= "    protected {$param['type']} \${$param['prop']};\n\n";
        }
    }

    if (count($allParams) > 0) {
        $classContent .= "    /**\n";
        foreach ($allParams as $param) {
            $desc = $param['description'] !== '' ? "  {$param['description']}" : '';
            $classContent .= "     * @param  {$param['type']}  \${$param['var']}{$desc}\n";
        }
        $classContent .= "     */\n";
    }

    // Constructor signature
    $classContent .= '    public function __construct(';
    if (count($allParams) > 0) {
        $classContent .= "\n";
        foreach ($allParams as $param) {
            $default = $param['required'] ? '' : ' = null';
            $visibility = $param['collides'] ? '' : 'protected ';
            $classContent .= "        {$visibility}{$param['type']} \${$param['var']}{$default},\n";
        }
        $classContent .= '    ';
    }
    $assignments = array_values(array_filter($allParams, fn (array $p): bool => $p['collides']));
    if (count($assignments) > 0) {
        $classContent .= ") {\n";
        foreach ($assignments as $param) {
            $classContent .= "        \$this->{$param['prop']} = \${$param['var']};\n";
        }
        $classContent .= "    }\n\n";
    } else {
        $classContent .= ") {}\n\n";
    }

    // resolveEndpoint() with path parameter interpolation
    $resolvedPath = $path;
    if (count($pathParameters) > 0) {
        foreach ($pathParameters as $param) {
            $rawName = (string) $param['name'];
            $varName = parameterVariableName($rawName);
            $propName = in_array($varName, $reservedProps, true) ? "{$varName}Param" : $varName;
            $resolvedPath = str_replace("{{$rawName}}", "{\$this->{$propName}}", $resolvedPath);
        }
        $endpointExpression = "\"{$resolvedPath}\"";
    } else {
        $endpointExpression = "'{$resolvedPath}'";
    }

    $classContent .= "    public function resolveEndpoint(): string\n";
    $classContent .= "    {\n";
    $classContent .= "        return {$endpointExpression};\n";
    $classContent .= "    }\n";

    // defaultQuery() / defaultBody()
    if (count($inputParameters) > 0) {
        $methodBodyName = $method === 'GET' ? 'defaultQuery' : 'defaultBody';
        $classContent .= "\n    protected function {$methodBodyName}(): array\n";
        $classContent .= "    {\n";
        $classContent .= "        return array_filter([\n";

        foreach ($inputParameters as $param) {
            $wireKey = parameterWireKey((string) $param['name']);
            $varName = parameterVariableName((string) $param['name']);
            $propName = in_array($varName, $reservedProps, true) ? "{$varName}Param" : $varName;
            $classContent .= "            '{$wireKey}' => \$this->{$propName},\n";
        }

        $classContent .= "        ], fn (mixed \$value): bool => \$value !== null);\n";
        $classContent .= "    }\n";
    }

    $classContent .= "}\n";

    $out = "{$target}/Requests/{$resource}/{$className}.php";
    $dir = dirname($out);

    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    file_put_contents($out, $classContent);
}

// Generate Resource classes
$groups = collect($endpoints)->groupBy('group');

foreach ($groups as $group => $groupEndpoints) {
    $resourceName = (string) Str::of((string) $group)->camel()->ucfirst();
    $namespace = 'HelgeSverre\\Snov\\Resources';

    $imports = [
        'Saloon\\Http\\BaseResource',
        'Saloon\\Http\\Response',
    ];

    foreach ($groupEndpoints as $endpoint) {
        $methodName = endpointMethodName((string) $endpoint['title']);
        $requestClassName = ucfirst($methodName).'Request';
        $imports[] = "HelgeSverre\\Snov\\Requests\\{$resourceName}\\{$requestClassName}";
    }

    sort($imports);

    $classContent = "<?php\n\nnamespace {$namespace};\n\n";
    foreach ($imports as $import) {
        $classContent .= "use {$import};\n";
    }

    $classContent .= "\nclass {$resourceName} extends BaseResource\n{\n";

    $seenMethods = [];

    foreach ($groupEndpoints as $endpoint) {
        $methodName = endpointMethodName((string) $endpoint['title']);
        if (isset($seenMethods[$methodName])) {
            throw new RuntimeException("Duplicate method {$resourceName}::{$methodName}()");
        }
        $seenMethods[$methodName] = true;

        $requestClassName = ucfirst($methodName).'Request';
        $pathParameters = $endpoint['pathParameters'] ?? [];
        $inputParameters = $endpoint['inputParameters'] ?? [];
        $deprecated = (bool) ($endpoint['deprecated'] ?? false);
        $sunset = $endpoint['sunset'] ?? null;

        $description = (string) Str::of(sanitizeDocText((string) ($endpoint['description'] ?? '')))
            ->wordWrap(80)
            ->replace("\n", "\n     * ");

        $classContent .= "    /**\n";
        if ($description !== '') {
            $classContent .= "     * {$description}\n";
            $classContent .= "     *\n";
        }
        if ($deprecated) {
            $sunsetNote = $sunset ? " Scheduled for removal on {$sunset}." : '';
            $classContent .= "     * @deprecated This endpoint is deprecated by Snov.io.{$sunsetNote}\n";
            $classContent .= "     *\n";
        }
        $classContent .= "     * @return Response\n";
        $classContent .= "     */\n";
        $classContent .= "    public function {$methodName}(";

        $allParams = [];
        foreach ($pathParameters as $param) {
            $allParams[] = [
                'var' => parameterVariableName((string) $param['name']),
                'type' => 'string|int',
                'required' => true,
            ];
        }
        foreach ($inputParameters as $param) {
            $allParams[] = [
                'var' => parameterVariableName((string) $param['name']),
                'type' => 'mixed',
                'required' => false,
            ];
        }

        if (count($allParams) > 0) {
            $classContent .= "\n";
            foreach ($allParams as $param) {
                $default = $param['required'] ? '' : ' = null';
                $classContent .= "        {$param['type']} \${$param['var']}{$default},\n";
            }
            $classContent .= '    ';
        }

        $classContent .= "): Response\n";
        $classContent .= "    {\n";
        $classContent .= "        return \$this->connector->send(new {$requestClassName}(";

        if (count($allParams) > 0) {
            $classContent .= "\n";
            foreach ($allParams as $param) {
                $classContent .= "            {$param['var']}: \${$param['var']},\n";
            }
            $classContent .= '        ';
        }

        $classContent .= "));\n";
        $classContent .= "    }\n\n";
    }

    $classContent .= "}\n";

    $out = "{$target}/Resources/{$resourceName}.php";
    file_put_contents($out, $classContent);

    echo "Generated resource {$resourceName} (".count($groupEndpoints)." endpoints)\n";
}

echo 'Total generated request classes: '.count($seenRequestClasses)."\n";
