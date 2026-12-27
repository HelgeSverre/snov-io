<?php

declare(strict_types=1);

require './vendor/autoload.php';

use Illuminate\Support\Str;
use Symfony\Component\DomCrawler\Crawler;

/**
 * Normalize Snov.io sidebar group names into clean SDK resource group names.
 */
function normalizeGroupName(string $groupName): string
{
    // Fix Cyrillic "С" (U+0421) in "Multi-channel Сampaigns" on Snov.io's docs page.
    $groupName = str_replace("\u{0421}", 'C', trim($groupName));

    return match ($groupName) {
        'Email Finder & Data Enrichment' => 'Email Finder',
        'Email account' => 'Email Account',
        'Multi-channel Campaigns' => 'Campaigns',
        'CRM' => 'Crm',
        default => $groupName,
    };
}

/**
 * Extract sidebar section ID => normalized group name mapping.
 *
 * @return array<string, string>
 */
function extractApiGroups(string $htmlContent): array
{
    $crawler = new Crawler($htmlContent);
    $apiGroups = [];

    $crawler->filter('aside#api-mobile-switcher ul > li.has-ul')->each(function (Crawler $node) use (&$apiGroups): void {
        if ($node->filter('p')->count() === 0) {
            return;
        }

        $groupName = normalizeGroupName($node->filter('p')->first()->text());

        $node->filter('ul.nested li a')->each(function (Crawler $childNode) use (&$apiGroups, $groupName): void {
            $id = ltrim((string) $childNode->attr('href'), '#');

            if ($id !== '') {
                $apiGroups[$id] = $groupName;
            }
        });
    });

    return $apiGroups;
}

/**
 * Normalize a raw Snov.io endpoint URL into a clean base URL with {param} path placeholders.
 */
function normalizeEndpointUrl(string $rawUrl): string
{
    // Strip any example query strings such as ?task_hash={hash_from_1}.
    $url = explode('?', trim($rawUrl), 2)[0];

    // Normalize square-bracket path placeholders like [campaign_id] or [campaignId] to {param}.
    $url = (string) preg_replace('/\[([A-Za-z0-9_]+)\]/', '{$1}', $url);

    // Normalize unbracketed webhook_id placeholder in webhook endpoints.
    $url = (string) preg_replace('#/webhook_id(?=/|$)#', '/{webhook_id}', $url);

    return $url;
}

/**
 * Extract ordered path parameter names from a normalized endpoint URL.
 *
 * @return array<int, string>
 */
function extractPathParameterNames(string $url): array
{
    preg_match_all('/\{([A-Za-z0-9_]+)\}/', $url, $matches);

    return array_values(array_unique($matches[1] ?? []));
}

/**
 * Derive a clean, unique title for a sub-endpoint inside a multi-endpoint section.
 */
function deriveSubEndpointTitle(string $method, string $url): string
{
    $path = parse_url($url, PHP_URL_PATH) ?? '';
    // Strip leading /v1/ or /v2/
    $path = (string) preg_replace('#^/v\d+/#', '', $path);
    // Strip path parameter segments like {task_hash}
    $segments = array_values(array_filter(
        explode('/', $path),
        fn (string $segment): bool => $segment !== '' && ! str_starts_with($segment, '{')
    ));

    $action = match (true) {
        end($segments) === 'start' => 'Start',
        end($segments) === 'result' => 'Get',
        strtoupper($method) === 'GET' => 'Get',
        strtoupper($method) === 'POST' => 'Create',
        strtoupper($method) === 'PATCH' || strtoupper($method) === 'PUT' => 'Update',
        strtoupper($method) === 'DELETE' => 'Delete',
        default => ucfirst(strtolower($method)),
    };

    $isResult = end($segments) === 'result';

    if (in_array(end($segments), ['start', 'result'], true)) {
        array_pop($segments);
    }

    $words = [];
    foreach ($segments as $segment) {
        foreach (explode('-', $segment) as $word) {
            $words[] = match (strtolower($word)) {
                'li' => 'LinkedIn',
                'urls' => 'URLs',
                'url' => 'URL',
                'id' => 'ID',
                default => $word,
            };
        }
    }

    // Remove redundant repeated content words (e.g., "domain search domain emails" -> "domain search emails")
    $keepRepeats = ['by', 'of', 'to', 'in', 'for', 'and', 'with'];
    $seenWords = [];
    $cleanWords = [];
    foreach ($words as $word) {
        $lower = strtolower($word);
        if (in_array($lower, $keepRepeats, true) || ! isset($seenWords[$lower])) {
            $cleanWords[] = $word;
            $seenWords[$lower] = true;
        }
    }

    $title = trim($action.' '.implode(' ', $cleanWords));

    if ($isResult) {
        $title .= ' result';
    }

    return $title;
}

/**
 * Extract parameter rows from a `.table.code` DOM element.
 *
 * @return array<int, array{raw: string, name: string, required: bool, description: string}>
 */
function extractTableParameters(DOMXPath $xpath, DOMElement $table): array
{
    $params = [];
    $rows = $xpath->query('.//tbody/tr', $table);

    if ($rows === false) {
        return $params;
    }

    foreach ($rows as $row) {
        $nameNodes = $xpath->query('./td[1]//div[contains(@class,"color-one") or contains(@class,"color-two")]', $row);

        if ($nameNodes === false || $nameNodes->length === 0) {
            continue;
        }

        $rawName = trim((string) preg_replace('/\s+/', ' ', $nameNodes->item(0)->textContent));

        if ($rawName === '') {
            continue;
        }

        $requiredNodes = $xpath->query('./td[1]//*[contains(@class,"required")]', $row);
        $required = $requiredNodes !== false && $requiredNodes->length > 0;

        $descNodes = $xpath->query('./td[2]', $row);
        $description = ($descNodes !== false && $descNodes->length > 0)
            ? trim((string) preg_replace('/\s+/', ' ', $descNodes->item(0)->textContent))
            : '';

        // Collapse bracketed array keys (emails[], customFields[specialization]) and dotted nested keys (filters.prospect...)
        $topLevelName = trim((string) preg_replace('/[\[\.].*$/', '', $rawName));

        if ($topLevelName === '') {
            continue;
        }

        $params[] = [
            'raw' => $rawName,
            'name' => $topLevelName,
            'required' => $required,
            'description' => $description,
        ];
    }

    return $params;
}

/**
 * Collapse raw parameter rows into unique top-level parameters.
 *
 * @param  array<int, array{raw: string, name: string, required: bool, description: string}>  $rawParams
 * @return array<int, array{name: string, required: bool, description: string}>
 */
function collapseParameters(array $rawParams): array
{
    $collapsed = [];

    foreach ($rawParams as $param) {
        $key = $param['name'];
        $isNested = str_contains($param['raw'], '.');

        if (! isset($collapsed[$key])) {
            $collapsed[$key] = [
                'name' => $key,
                'required' => $isNested ? false : $param['required'],
                'description' => $isNested
                    ? "Nested configuration array (e.g. {$param['raw']})."
                    : $param['description'],
            ];
        } elseif (! $isNested && $param['description'] !== '') {
            $collapsed[$key]['description'] = $param['description'];
            $collapsed[$key]['required'] = $param['required'];
        }
    }

    return array_values($collapsed);
}

/**
 * Extract all API endpoints from the Snov.io HTML documentation page.
 *
 * @param  array<string, string>  $groups
 * @return array<int, array<string, mixed>>
 */
function extractAllApiDocumentation(string $htmlContent, array $groups): array
{
    libxml_use_internal_errors(true);
    $dom = new DOMDocument;
    $dom->loadHTML('<?xml encoding="utf-8" ?>'.$htmlContent);
    $xpath = new DOMXPath($dom);

    $apiEndpoints = [];
    $skipIds = ['Authentification', 'webhooks-description'];

    $wrappers = $xpath->query('//*[contains(concat(" ", normalize-space(@class), " "), " paragraph-wrapper ")]');

    if ($wrappers === false) {
        return $apiEndpoints;
    }

    foreach ($wrappers as $wrapper) {
        if (! $wrapper instanceof DOMElement) {
            continue;
        }

        $sectionId = $wrapper->getAttribute('id');

        if ($sectionId === '' || in_array($sectionId, $skipIds, true) || ! isset($groups[$sectionId])) {
            continue;
        }

        $group = $groups[$sectionId];

        // Extract main section title (stripping HTTP method badge span).
        $sectionTitle = '';
        $firstH5 = $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " title-h5 ")][1]', $wrapper);

        if ($firstH5 !== false && $firstH5->length > 0) {
            $h5Node = $firstH5->item(0);
            $clone = $h5Node->cloneNode(true);
            if ($clone instanceof DOMElement) {
                $spans = $clone->getElementsByTagName('span');
                while ($spans->length > 0) {
                    $span = $spans->item(0);
                    $span?->parentNode?->removeChild($span);
                }
                $sectionTitle = trim((string) preg_replace('/\s+/', ' ', $clone->textContent));
            }
        }

        // Extract section description paragraphs.
        $descriptions = [];
        $descNodes = $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " description ")]', $wrapper);
        if ($descNodes !== false) {
            foreach ($descNodes as $descNode) {
                $text = trim((string) preg_replace('/\s+/', ' ', $descNode->textContent));
                if ($text !== '') {
                    $descriptions[] = $text;
                }
            }
        }
        $sectionDescription = implode(' ', $descriptions);

        $wrapperText = trim((string) preg_replace('/\s+/', ' ', $wrapper->textContent));
        $deprecated = (bool) preg_match('/this method is deprecated\b/i', $wrapperText);
        $sunset = null;
        if ($deprecated && preg_match('/stop working on ([A-Z][a-z]+ \d{1,2}, \d{4})/i', $wrapperText, $m)) {
            $sunset = $m[1];
        }

        // Walk headings and code tables in DOM order to split multi-endpoint sections cleanly.
        $nodes = $xpath->query('.//*[contains(@class,"title-h5") or contains(@class,"code")]', $wrapper);

        if ($nodes === false) {
            continue;
        }

        $subEndpoints = [];
        $current = null;
        $mode = null; // 'input' | 'output' | null
        $lastSubHeading = '';

        foreach ($nodes as $el) {
            if (! $el instanceof DOMElement) {
                continue;
            }

            $cls = $el->getAttribute('class');

            if (str_contains($cls, 'code') && str_contains($cls, 'dark')) {
                $rows = $xpath->query('.//tbody/tr', $el);
                if ($rows === false) {
                    continue;
                }

                foreach ($rows as $row) {
                    $tds = $xpath->query('./td', $row);
                    if ($tds === false || $tds->length < 2) {
                        continue;
                    }

                    $method = strtoupper(trim((string) preg_replace('/\s+/', ' ', $tds->item(0)->textContent)));
                    $rawUrl = trim((string) preg_replace('/\s+/', ' ', $tds->item(1)->textContent));

                    if (! str_contains($rawUrl, 'api.snov.io') || ! in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
                        continue;
                    }

                    if ($current !== null) {
                        $subEndpoints[] = $current;
                    }

                    $normalizedUrl = normalizeEndpointUrl($rawUrl);

                    $current = [
                        'method' => $method,
                        'endpoint' => $normalizedUrl,
                        'subHeading' => $lastSubHeading,
                        'rawInputParameters' => [],
                        'rawOutputParameters' => [],
                    ];
                    $mode = null;
                }
            } elseif (str_contains($cls, 'title-h5')) {
                $headingText = trim((string) preg_replace('/\s+/', ' ', $el->textContent));

                if (stripos($headingText, 'Input parameters') !== false) {
                    $mode = 'input';
                } elseif (stripos($headingText, 'Output parameters') !== false) {
                    $mode = 'output';
                } else {
                    $mode = null;
                    if (! in_array(strtolower($headingText), ['request', 'request header', 'code examples', 'request example', 'response example', 'credit cost'], true)
                        && ! str_starts_with(strtolower($headingText), 'response example')) {
                        $lastSubHeading = $headingText;
                    }
                }
            } elseif (str_contains($cls, 'table') && str_contains($cls, 'code') && $current !== null) {
                if ($mode === 'input') {
                    $current['rawInputParameters'] = array_merge(
                        $current['rawInputParameters'],
                        extractTableParameters($xpath, $el)
                    );
                } elseif ($mode === 'output') {
                    $current['rawOutputParameters'] = array_merge(
                        $current['rawOutputParameters'],
                        extractTableParameters($xpath, $el)
                    );
                }
            }
        }

        if ($current !== null) {
            $subEndpoints[] = $current;
        }

        $isMulti = count($subEndpoints) > 1;

        foreach ($subEndpoints as $index => $sub) {
            $title = $isMulti
                ? deriveSubEndpointTitle($sub['method'], $sub['endpoint'])
                : $sectionTitle;

            $pathParamNames = extractPathParameterNames($sub['endpoint']);
            $allInputParams = collapseParameters($sub['rawInputParameters']);

            // Separate path parameters from body/query input parameters while keeping descriptions.
            $pathParamNormalized = array_map(
                fn (string $name): string => strtolower((string) Str::camel($name)),
                $pathParamNames
            );

            $pathDescriptions = [];
            $filteredInputParams = [];

            foreach ($allInputParams as $param) {
                $normalizedName = strtolower((string) Str::camel($param['name']));
                $pathIndex = array_search($normalizedName, $pathParamNormalized, true);

                if ($pathIndex !== false) {
                    $pathDescriptions[$pathParamNames[$pathIndex]] = $param['description'];
                } else {
                    $filteredInputParams[] = $param;
                }
            }

            $pathParameters = array_map(
                fn (string $name): array => [
                    'name' => $name,
                    'description' => $pathDescriptions[$name] ?? "The {$name} path parameter.",
                ],
                $pathParamNames
            );

            $endpointData = [
                'id' => $isMulti ? "{$sectionId}_".($index + 1) : $sectionId,
                'group' => $group,
                'title' => $title,
                'method' => $sub['method'],
                'description' => $sectionDescription,
                'deprecated' => $deprecated,
                'endpoint' => $sub['endpoint'],
                'pathParameters' => $pathParameters,
                'inputParameters' => $filteredInputParams,
                'outputParameters' => collapseParameters($sub['rawOutputParameters']),
            ];

            if ($sunset !== null) {
                $endpointData['sunset'] = $sunset;
            }

            $apiEndpoints[] = $endpointData;
        }
    }

    return $apiEndpoints;
}

$source = $argv[1] ?? 'https://snov.io/api';
$filepath = $argv[2] ?? 'api.json';

$html = file_get_contents($source);

if ($html === false) {
    fwrite(STDERR, "Failed to fetch Snov.io API docs from: {$source}\n");
    exit(1);
}

$groups = extractApiGroups($html);
$apiDocumentation = extractAllApiDocumentation($html, $groups);

$json = json_encode($apiDocumentation, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

if ($json === false) {
    fwrite(STDERR, "Failed to encode api.json\n");
    exit(1);
}

file_put_contents($filepath, $json."\n");

echo 'Extracted '.count($apiDocumentation).' endpoints across '.count(array_unique(array_column($apiDocumentation, 'group')))." groups into {$filepath}\n";
