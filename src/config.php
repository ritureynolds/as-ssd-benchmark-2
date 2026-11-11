<?php
/**
 * Runtime configuration loader for As Ssd Benchmark 2.
 *
 * Reads settings from %LOCALAPPDATA%/As Ssd Benchmark 2/config.json. Returns
 * compiled defaults when the file is missing or malformed.
 */

declare(strict_types=1);

namespace AsSsdBenchmark\Config;

const CONFIG_DIR     = "As Ssd Benchmark 2";
const CONFIG_FILE    = "config.json";
const SCHEMA_VERSION = 2;

final class Settings
{
    public bool   $autoUpdate    = true;
    public bool   $telemetry     = false;
    public float  $uiScale       = 1.25;
    public string $logLevel      = "info";
    public int    $maxLogBytes   = 9437184;
    public string $updateChannel = "beta";
}

function config_path(): string
{
    $base = getenv("LOCALAPPDATA") ?: sys_get_temp_dir();
    return $base . DIRECTORY_SEPARATOR . CONFIG_DIR . DIRECTORY_SEPARATOR . CONFIG_FILE;
}

function load(): Settings
{
    $path = config_path();
    if (!is_readable($path)) {
        return new Settings();
    }
    $raw = file_get_contents($path);
    if ($raw === false) {
        return new Settings();
    }
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        return new Settings();
    }
    $s = new Settings();
    foreach ($data as $key => $value) {
        if (property_exists($s, $key)) {
            $s->$key = $value;
        }
    }
    return $s;
}

function save(Settings $s): void
{
    $path = config_path();
    @mkdir(dirname($path), 0777, true);
    file_put_contents($path, json_encode($s, JSON_PRETTY_PRINT));
}
