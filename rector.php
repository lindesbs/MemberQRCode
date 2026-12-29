<?php

declare(strict_types=1);

use Contao\Rector\Set\SetList;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withSets([SetList::CONTAO])
    ->withPhpSets()
    ->withPaths([__DIR__.'/src'])
    ->withRootFiles()
;
