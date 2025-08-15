<?php

declare(strict_types=1);

use PhpCsFixer\Fixer\ClassNotation\OrderedTraitsFixer;
use PhpCsFixer\Fixer\ClassNotation\SingleTraitInsertPerStatementFixer;
use PhpCsFixer\Fixer\ClassNotation\VisibilityRequiredFixer;
use PhpCsFixer\Fixer\ControlStructure\TrailingCommaInMultilineFixer;
use PhpCsFixer\Fixer\ControlStructure\YodaStyleFixer;
use PhpCsFixer\Fixer\StringNotation\SingleQuoteFixer;
use PhpCsFixer\Fixer\Whitespace\NoExtraBlankLinesFixer;
use Symplify\EasyCodingStandard\Config\ECSConfig;

return ECSConfig::configure()
    ->withRules(
        [
            OrderedTraitsFixer::class,
            SingleQuoteFixer::class,
            NoExtraBlankLinesFixer::class,
            SingleTraitInsertPerStatementFixer::class,
        ]
    )
    ->withConfiguredRule(
        checkerClass: YodaStyleFixer::class,
        configuration: [
            'equal' => false,
            'identical' => false,
            'less_and_greater' => false,
        ]
    )
    ->withConfiguredRule(
        checkerClass: TrailingCommaInMultilineFixer::class,
        configuration: [
            'elements' => ['arrays'],
        ]
    )
    ->withPaths(
        [
            __DIR__ . '/app',
            __DIR__ . '/modules',
            __DIR__ . '/routes',
            __DIR__ . '/database',
            __DIR__ . '/config',
            __DIR__ . '/tests',
            __DIR__ . '/ecs.php',
        ]
    )
    ->withPreparedSets(
        psr12: true,
        cleanCode: true
    )
    ->withSkip([
        VisibilityRequiredFixer::class,
    ])
    ->withParallel()
    ->withCache('.ecs_cache');
