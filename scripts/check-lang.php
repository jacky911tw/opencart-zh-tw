#!/usr/bin/env php
<?php
/**
 * OpenCart zh-TW Language Audit Tool
 *
 * Compares zh-TW language files against official en-gb across admin, catalog, and install.
 * Checks:
 *  1. File parity (missing / extra files, flag icons)
 *  2. UTF-8 BOM & PHP syntax errors
 *  3. Translation key parity (missing / obsolete keys)
 *  4. printf/sprintf placeholder consistency (prevents PHP 8 ValueError)
 *  5. Frontend locale bindings (datepicker, summernote)
 *
 * Usage:
 *   php scripts/check-lang.php [--no-lint] [--allow-extra-keys]
 */

declare(strict_types=1);

$options = array_slice($argv ?? [], 1);
$runLint = !in_array('--no-lint', $options, true);
$allowExtraKeys = in_array('--allow-extra-keys', $options, true);

$rootDir = dirname(__DIR__);
$sourceLocale = 'en-gb';
$targetLocale = 'zh-TW';

$areas = [
    'admin'   => $rootDir . '/upload/admin/language',
    'catalog' => $rootDir . '/upload/catalog/language',
    'install' => $rootDir . '/upload/install/language',
];

// Keys that are intentionally commented out in en-gb (English default) but required in zh-TW.
$allowedExtraKeysByFile = [
    'admin/zh-TW.php' => ['summernote'],
];

$errors = [];
$warnings = [];
$stats = [
    'files_checked'        => 0,
    'missing_files'        => 0,
    'extra_files'          => 0,
    'bom_errors'           => 0,
    'syntax_errors'        => 0,
    'missing_keys'         => 0,
    'extra_keys'           => 0,
    'placeholder_errors'   => 0,
    'config_errors'        => 0,
];

/**
 * Recursively list relative file paths under a directory (using forward slashes).
 *
 * @return array<int, string>
 */
function listRelativeFiles(string $baseDir): array {
    if (!is_dir($baseDir)) {
        return [];
    }

    $files = [];
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($baseDir, FilesystemIterator::SKIP_DOTS)
    );

    $prefixLen = strlen(rtrim($baseDir, '/\\')) + 1;

    foreach ($iterator as $fileInfo) {
        if (!$fileInfo->isFile()) {
            continue;
        }
        $rel = substr($fileInfo->getPathname(), $prefixLen);
        $files[] = str_replace('\\', '/', $rel);
    }

    sort($files);
    return $files;
}

/**
 * Map a source en-gb relative path to its expected zh-TW relative path.
 */
function mapRelativePath(string $rel, string $from, string $to): string {
    if ($rel === $from . '.php') {
        return $to . '.php';
    }
    if ($rel === $from . '.png') {
        return $to . '.png';
    }
    return $rel;
}

/**
 * Load an OpenCart language PHP file in an isolated scope and return $_.
 *
 * @return array<string, mixed>|null
 */
function loadLanguageArray(string $filePath): ?array {
    $_ = [];
    try {
        require $filePath;
    } catch (Throwable $e) {
        return null;
    }
    return $_;
}

/**
 * Extract normalized sprintf/printf placeholders from a string.
 * Returns null if string is not a string; returns ordered list of placeholder types.
 *
 * @return array<int, string>
 */
function extractPlaceholders(string $text): array {
    // Strip escaped literal percent signs first.
    $cleaned = str_replace('%%', '', $text);

    // Match standard PHP printf conversion specifiers.
    // Avoid false positives like "100% off" (percent followed by space/punctuation).
    $pattern = '/%(?:(\d+)\$)?([+-]?(?:[ 0]|\'.)?-?\d*(?:\.\d+)?)([bcdeEfFgGhHosuxX])/';

    if (!preg_match_all($pattern, $cleaned, $matches, PREG_SET_ORDER)) {
        return [];
    }

    $result = [];
    $positional = [];
    $hasPositional = false;

    foreach ($matches as $m) {
        $pos = $m[1];
        $spec = $m[3];
        if ($pos !== '') {
            $hasPositional = true;
            $positional[(int)$pos] = $spec;
        } else {
            $result[] = $spec;
        }
    }

    if ($hasPositional) {
        ksort($positional);
        return array_values($positional);
    }

    return $result;
}

/**
 * Check if a file starts with a UTF-8 BOM.
 */
function hasUtf8Bom(string $filePath): bool {
    $fh = fopen($filePath, 'rb');
    if ($fh === false) {
        return false;
    }
    $bytes = fread($fh, 3);
    fclose($fh);
    return $bytes === "\xEF\xBB\xBF";
}

/**
 * Run `php -l` syntax check on a file.
 */
function checkPhpSyntax(string $filePath): ?string {
    $cmd = escapeshellarg(PHP_BINARY) . ' -l -n ' . escapeshellarg($filePath) . ' 2>&1';
    $output = [];
    $exitCode = 0;
    exec($cmd, $output, $exitCode);

    if ($exitCode !== 0) {
        return trim(implode(' ', $output));
    }
    return null;
}

echo "=== OpenCart zh-TW Language Audit ===\n";
echo "Source: {$sourceLocale} | Target: {$targetLocale}\n\n";

foreach ($areas as $areaName => $langBaseDir) {
    $srcDir = $langBaseDir . '/' . $sourceLocale;
    $dstDir = $langBaseDir . '/' . $targetLocale;

    if (!is_dir($srcDir)) {
        $errors[] = "[{$areaName}] Source directory not found: {$srcDir}";
        continue;
    }
    if (!is_dir($dstDir)) {
        $errors[] = "[{$areaName}] Target directory not found: {$dstDir}";
        continue;
    }

    $srcFiles = listRelativeFiles($srcDir);
    $dstFiles = listRelativeFiles($dstDir);

    $expectedDstFiles = [];
    $dstToSrcMap = [];
    foreach ($srcFiles as $rel) {
        $mapped = mapRelativePath($rel, $sourceLocale, $targetLocale);
        $expectedDstFiles[] = $mapped;
        $dstToSrcMap[$mapped] = $rel;
    }

    $missingFiles = array_diff($expectedDstFiles, $dstFiles);
    $extraFiles = array_diff($dstFiles, $expectedDstFiles);

    foreach ($missingFiles as $mf) {
        $stats['missing_files']++;
        $errors[] = "[{$areaName}] MISSING FILE: {$targetLocale}/{$mf}";
    }

    foreach ($extraFiles as $ef) {
        $stats['extra_files']++;
        $errors[] = "[{$areaName}] EXTRA FILE (not in {$sourceLocale}): {$targetLocale}/{$ef}";
    }

    $commonFiles = array_intersect($expectedDstFiles, $dstFiles);

    foreach ($commonFiles as $dstRel) {
        if (!str_ends_with($dstRel, '.php')) {
            continue;
        }

        $stats['files_checked']++;
        $srcRel = $dstToSrcMap[$dstRel];
        $srcPath = $srcDir . '/' . $srcRel;
        $dstPath = $dstDir . '/' . $dstRel;

        // 1. UTF-8 BOM check
        if (hasUtf8Bom($dstPath)) {
            $stats['bom_errors']++;
            $errors[] = "[{$areaName}] UTF-8 BOM: {$targetLocale}/{$dstRel}";
        }

        // 2. PHP syntax check
        if ($runLint) {
            $lintErr = checkPhpSyntax($dstPath);
            if ($lintErr !== null) {
                $stats['syntax_errors']++;
                $errors[] = "[{$areaName}] SYNTAX ERROR: {$targetLocale}/{$dstRel} -> {$lintErr}";
                continue;
            }
        }

        // 3. Key & placeholder comparison
        $srcData = loadLanguageArray($srcPath);
        $dstData = loadLanguageArray($dstPath);

        if ($srcData === null) {
            $errors[] = "[{$areaName}] FAILED TO LOAD SOURCE: {$sourceLocale}/{$srcRel}";
            continue;
        }
        if ($dstData === null) {
            $stats['syntax_errors']++;
            $errors[] = "[{$areaName}] FAILED TO LOAD TARGET: {$targetLocale}/{$dstRel}";
            continue;
        }

        $missingKeys = array_diff_key($srcData, $dstData);
        $extraKeys = array_diff_key($dstData, $srcData);

        $fileKey = $areaName . '/' . $dstRel;
        if (isset($allowedExtraKeysByFile[$fileKey])) {
            foreach ($allowedExtraKeysByFile[$fileKey] as $allowedKey) {
                unset($extraKeys[$allowedKey]);
            }
        }

        if (!empty($missingKeys)) {
            $count = count($missingKeys);
            $stats['missing_keys'] += $count;
            $keyList = implode(', ', array_keys($missingKeys));
            $errors[] = "[{$areaName}] MISSING KEYS ({$count}) in {$targetLocale}/{$dstRel}: {$keyList}";
        }

        if (!empty($extraKeys)) {
            $count = count($extraKeys);
            $stats['extra_keys'] += $count;
            $keyList = implode(', ', array_keys($extraKeys));
            $msg = "[{$areaName}] EXTRA KEYS ({$count}) in {$targetLocale}/{$dstRel}: {$keyList}";
            if ($allowExtraKeys) {
                $warnings[] = $msg;
            } else {
                $errors[] = $msg;
            }
        }

        foreach ($srcData as $key => $srcVal) {
            if (!array_key_exists($key, $dstData)) {
                continue;
            }
            if (!is_string($srcVal) || !is_string($dstData[$key])) {
                continue;
            }

            $srcPh = extractPlaceholders($srcVal);
            $dstPh = extractPlaceholders($dstData[$key]);

            if ($srcPh !== $dstPh) {
                $stats['placeholder_errors']++;
                $errors[] = sprintf(
                    "[%s] PLACEHOLDER MISMATCH in %s/%s ['%s']: en-gb=[%s] vs zh-TW=[%s]",
                    $areaName,
                    $targetLocale,
                    $dstRel,
                    $key,
                    implode(',', $srcPh),
                    implode(',', $dstPh)
                );
            }
        }
    }
}

// 4. Frontend locale & main locale config sanity checks
$adminMain = loadLanguageArray($areas['admin'] . "/{$targetLocale}/{$targetLocale}.php");
if ($adminMain !== null) {
    if (($adminMain['code'] ?? '') !== $targetLocale) {
        $stats['config_errors']++;
        $errors[] = "[admin] zh-TW.php 'code' should be '{$targetLocale}', got '" . ($adminMain['code'] ?? '') . "'";
    }
    if (($adminMain['datepicker'] ?? '') !== 'zh-tw') {
        $stats['config_errors']++;
        $errors[] = "[admin] zh-TW.php 'datepicker' should be 'zh-tw', got '" . ($adminMain['datepicker'] ?? '') . "'";
    }
    $summernote = $adminMain['summernote'] ?? '';
    if ($summernote !== 'zh-TW') {
        $stats['config_errors']++;
        $errors[] = "[admin] zh-TW.php 'summernote' should be 'zh-TW', got '{$summernote}'";
    } else {
        $summernoteFile = $rootDir . '/upload/admin/view/javascript/summernote/lang/summernote-zh-TW.min.js';
        if (!file_exists($summernoteFile)) {
            $stats['config_errors']++;
            $errors[] = "[admin] Missing summernote language asset: {$summernoteFile}";
        }
    }
}

$catalogMain = loadLanguageArray($areas['catalog'] . "/{$targetLocale}/{$targetLocale}.php");
if ($catalogMain !== null) {
    if (($catalogMain['code'] ?? '') !== $targetLocale) {
        $stats['config_errors']++;
        $errors[] = "[catalog] zh-TW.php 'code' should be '{$targetLocale}', got '" . ($catalogMain['code'] ?? '') . "'";
    }
    if (($catalogMain['datepicker'] ?? '') !== 'zh-tw') {
        $stats['config_errors']++;
        $errors[] = "[catalog] zh-TW.php 'datepicker' should be 'zh-tw', got '" . ($catalogMain['datepicker'] ?? '') . "'";
    }
}

// Print report
echo "Files checked:        {$stats['files_checked']}\n";
echo "Missing files:        {$stats['missing_files']}\n";
echo "Extra files:          {$stats['extra_files']}\n";
echo "UTF-8 BOM errors:     {$stats['bom_errors']}\n";
echo "PHP syntax errors:    {$stats['syntax_errors']}\n";
echo "Missing keys:         {$stats['missing_keys']}\n";
echo "Extra keys:           {$stats['extra_keys']}\n";
echo "Placeholder errors:   {$stats['placeholder_errors']}\n";
echo "Config errors:        {$stats['config_errors']}\n";
echo "\n";

if (!empty($warnings)) {
    echo "--- WARNINGS (" . count($warnings) . ") ---\n";
    foreach ($warnings as $w) {
        echo "WARN: {$w}\n";
    }
    echo "\n";
}

if (!empty($errors)) {
    echo "--- ERRORS (" . count($errors) . ") ---\n";
    foreach ($errors as $e) {
        echo "ERR:  {$e}\n";
    }
    echo "\nAudit FAILED with " . count($errors) . " error(s).\n";
    exit(1);
}

echo "Audit PASSED: All {$stats['files_checked']} zh-TW language files match {$sourceLocale} cleanly!\n";
exit(0);
