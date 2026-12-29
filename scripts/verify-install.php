#!/usr/bin/env php
<?php
/**
 * End-to-End Install SQL Verification Script
 *
 * Executes OpenCart's real ModelInstallInstall::database() against official opencart.sql
 * and opencart_zh_tw.sql using a custom DB table prefix, then asserts Taiwan localization defaults.
 *
 * Environment variables:
 *   DB_HOST   (default: 127.0.0.1)
 *   DB_PORT   (default: 3306)
 *   DB_USER   (default: root)
 *   DB_PASS   (default: testpass)
 *   DB_NAME   (default: opencart_test)
 *   DB_PREFIX (default: tw_)
 */

declare(strict_types=1);

$rootDir = dirname(__DIR__);

define('DIR_APPLICATION', $rootDir . '/upload/install/');
define('DIR_SYSTEM', $rootDir . '/upload/system/');

require_once DIR_SYSTEM . 'helper/general.php';
require_once DIR_SYSTEM . 'library/db.php';
require_once DIR_SYSTEM . 'library/db/mysqli.php';
require_once DIR_SYSTEM . 'engine/model.php';
require_once DIR_APPLICATION . 'model/install/install.php';

$host   = getenv('DB_HOST') ?: '127.0.0.1';
$port   = getenv('DB_PORT') ?: '3306';
$user   = getenv('DB_USER') ?: 'root';
$pass   = getenv('DB_PASS') ?: 'testpass';
$dbName = getenv('DB_NAME') ?: 'opencart_test';
$prefix = getenv('DB_PREFIX') ?: 'tw_';

// Wait up to 30 seconds for MySQL readiness
$ready = false;
for ($i = 0; $i < 30; $i++) {
    try {
        $probe = new mysqli($host, $user, $pass, $dbName, (int)$port);
        if (!$probe->connect_errno) {
            $probe->close();
            $ready = true;
            break;
        }
    } catch (Throwable $e) {
    }
    sleep(1);
}

if (!$ready) {
    fwrite(STDERR, "ERROR: MySQL at {$host}:{$port} did not become ready in time.\n");
    exit(1);
}

echo "Running ModelInstallInstall::database() with prefix '{$prefix}'...\n";

$model = new ModelInstallInstall(new stdClass());
$model->database([
    'db_driver'   => 'mysqli',
    'db_hostname' => $host,
    'db_username' => $user,
    'db_password' => $pass,
    'db_database' => $dbName,
    'db_port'     => $port,
    'db_prefix'   => $prefix,
    'username'    => 'admin',
    'password'    => 'admin1234',
    'email'       => 'admin@example.com',
]);

$db = new DB('mysqli', $host, $user, $pass, $dbName, $port);

function failIf(bool $condition, string $message): void {
    if ($condition) {
        fwrite(STDERR, "ASSERTION FAILED: {$message}\n");
        exit(1);
    }
}

$country   = $db->query("SELECT name, address_format FROM `{$prefix}country` WHERE country_id = 206")->row;
$language  = $db->query("SELECT name, code, image, directory FROM `{$prefix}language` WHERE language_id = 1")->row;
$currency  = $db->query("SELECT title, code, symbol_left, decimal_place FROM `{$prefix}currency`")->rows;
$twZones   = (int)$db->query("SELECT COUNT(*) AS cnt FROM `{$prefix}zone` WHERE country_id = 206")->row['cnt'];
$geoZones  = $db->query("SELECT geo_zone_id, name FROM `{$prefix}geo_zone` ORDER BY geo_zone_id")->rows;
$z2gzCount = (int)$db->query("SELECT COUNT(*) AS cnt FROM `{$prefix}zone_to_geo_zone`")->row['cnt'];
$taxRates  = $db->query("SELECT tax_rate_id, geo_zone_id, name, rate FROM `{$prefix}tax_rate`")->rows;
$userGroup = $db->query("SELECT user_group_id, name, LENGTH(permission) AS perm_len FROM `{$prefix}user_group` WHERE user_group_id = 1")->row;

$settingsRows = $db->query("SELECT `key`, value FROM `{$prefix}setting` WHERE `key` IN ('config_country_id','config_zone_id','config_timezone','config_language','config_admin_language','config_currency')")->rows;
$settings = [];
foreach ($settingsRows as $r) {
    $settings[$r['key']] = $r['value'];
}

$currAutoInc = (int)$db->query("SELECT AUTO_INCREMENT FROM information_schema.TABLES WHERE TABLE_SCHEMA = '" . $db->escape($dbName) . "' AND TABLE_NAME = '" . $db->escape($prefix . 'currency') . "'")->row['AUTO_INCREMENT'];
$geoAutoInc  = (int)$db->query("SELECT AUTO_INCREMENT FROM information_schema.TABLES WHERE TABLE_SCHEMA = '" . $db->escape($dbName) . "' AND TABLE_NAME = '" . $db->escape($prefix . 'geo_zone') . "'")->row['AUTO_INCREMENT'];

failIf(($country['name'] ?? '') !== '臺灣', 'Country 206 name should be 臺灣');
failIf(($language['code'] ?? '') !== 'zh-TW', 'Language 1 code should be zh-TW');
failIf(($language['image'] ?? '') !== 'zh-TW.png', 'Language 1 image should be zh-TW.png');
failIf(count($currency) !== 1 || ($currency[0]['code'] ?? '') !== 'TWD', 'Currency should contain only TWD');
failIf($currAutoInc !== 2, "Expected currency AUTO_INCREMENT=2, got {$currAutoInc}");
failIf($twZones !== 22, "Expected 22 Taiwan zones, got {$twZones}");
failIf(count($geoZones) !== 3, 'Expected 3 Taiwan geo zones');
failIf($geoAutoInc !== 6, "Expected geo_zone AUTO_INCREMENT=6, got {$geoAutoInc}");
failIf($z2gzCount !== 44, "Expected 44 zone_to_geo_zone rows, got {$z2gzCount}");
failIf(count($taxRates) !== 1 || ($taxRates[0]['rate'] ?? '') !== '5.0000', 'Expected single 5% VAT tax rate');
failIf(($userGroup['name'] ?? '') !== '最高管理員' || (int)($userGroup['perm_len'] ?? 0) < 1000, 'Admin user group name or permissions invalid');
failIf(($settings['config_country_id'] ?? '') !== '206', 'config_country_id should be 206');
failIf(($settings['config_zone_id'] ?? '') !== '3136', 'config_zone_id should be 3136');
failIf(($settings['config_timezone'] ?? '') !== 'Asia/Taipei', 'config_timezone should be Asia/Taipei');
failIf(($settings['config_language'] ?? '') !== 'zh-TW', 'config_language should be zh-TW');
failIf(($settings['config_admin_language'] ?? '') !== 'zh-TW', 'config_admin_language should be zh-TW');
failIf(($settings['config_currency'] ?? '') !== 'TWD', 'config_currency should be TWD');

// Verify Taiwan north-to-south geographic ordering query matches expected sequence
$twOrder = "'KL','TP','NTP','TY','HC','HCC','MLC','TC','JHC','NTC','ULC','JY','JYC','TN','KH','PTC','YLC','HLC','TTC','PHC','KMC','LCHC'";
$sortedZones = $db->query("SELECT name FROM `{$prefix}zone` WHERE country_id = 206 AND status = 1 ORDER BY FIELD(code, {$twOrder}) = 0, FIELD(code, {$twOrder}), zone_id")->rows;
$sortedNames = array_column($sortedZones, 'name');
$expectedNames = [
    '基隆市', '臺北市', '新北市', '桃園市', '新竹市', '新竹縣',
    '苗栗縣', '臺中市', '彰化縣', '南投縣', '雲林縣',
    '嘉義市', '嘉義縣', '臺南市', '高雄市', '屏東縣',
    '宜蘭縣', '花蓮縣', '臺東縣',
    '澎湖縣', '金門縣', '連江縣',
];
failIf($sortedNames !== $expectedNames, 'Taiwan zone geographic sort order mismatch: ' . implode(', ', $sortedNames));

echo "Install SQL verification PASSED!\n";
exit(0);
