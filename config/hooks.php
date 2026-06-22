<?php

use JanHerman\Taxonomies\Taxonomies;

return [
    'system.loadPlugins:after' => fn () => Taxonomies::install(),
];
