<?php

declare(strict_types=1);

/**
 * Generate the PHP classes of src/V16, src/V201 and src/V21 from the OCPP JSON schemas
 * in resources/schemas. Run it through "composer generate", which also formats the
 * generated files with Pint.
 *
 * Usage:
 *   php generator/generate.php [type] [version]
 *
 *   type:    all (default) | enum | datatype | dataclass | interface
 *   version: all (default) | v16 | v201 | v21
 */

require __DIR__.'/../vendor/autoload.php';

use VampireEnergy\Ocpp\Generator\SchemaProcessor;
use VampireEnergy\Ocpp\Generator\SchemaToDataclass;
use VampireEnergy\Ocpp\Generator\SchemaToDatatypes;
use VampireEnergy\Ocpp\Generator\SchemaToEnum;
use VampireEnergy\Ocpp\Generator\SchemaToInterface;

$generators = [
    'enum' => SchemaToEnum::class,
    'datatype' => SchemaToDatatypes::class,
    'dataclass' => SchemaToDataclass::class,
    'interface' => SchemaToInterface::class,
];

$type = $argv[1] ?? 'all';
$version = $argv[2] ?? 'all';

if ($type !== 'all' && ! isset($generators[$type])) {
    fwrite(STDERR, "Unknown type {$type}, expected all, ".implode(', ', array_keys($generators)).".\n");
    exit(1);
}

if ($version !== 'all' && ! in_array($version, SchemaProcessor::SUPPORTED_VERSIONS, true)) {
    fwrite(STDERR, "Unknown version {$version}, expected all, ".implode(', ', SchemaProcessor::SUPPORTED_VERSIONS).".\n");
    exit(1);
}

$selectedGenerators = $type === 'all' ? $generators : [$type => $generators[$type]];
$selectedVersions = $version === 'all' ? SchemaProcessor::SUPPORTED_VERSIONS : [$version];

foreach ($selectedVersions as $selectedVersion) {
    foreach ($selectedGenerators as $generator) {
        new $generator($selectedVersion)->main();
    }
}
