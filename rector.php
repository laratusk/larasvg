<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\StmtsAwareInterface\SafeDeclareStrictTypesRector;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/src',
        __DIR__.'/tests',
        __DIR__.'/config',
    ])
    ->withSkip([
        __DIR__.'/vendor',
        __DIR__.'/try.php',

        // This package is published for third-party use and its public API
        // (e.g. withOption()/withOptions()) accepts arbitrary option names and
        // mixed values. PHP casts numeric-string array keys to int, so under
        // strict_types calls such as strlen($option) in buildCommand() would
        // start throwing TypeError where they currently work. Enabling
        // strict_types is therefore a breaking runtime change, not a
        // refactoring, and is intentionally left out.
        SafeDeclareStrictTypesRector::class,
    ])
    ->withPhpSets(php82: true)
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
        earlyReturn: true,
    );
