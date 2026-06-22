<?php

use Kirby\Cms\App as Kirby;
use JanHerman\Taxonomies\Taxonomies;

@include_once __DIR__ . '/vendor/autoload.php';

require_once __DIR__ . '/helpers.php';

Kirby::plugin('jan-herman/taxonomies', [
    'options' => [
        'slug' => 'taxonomies',
    ],
    'areas' => [
        'taxonomies' => fn (Kirby $kirby) => [
            'label'   => t('taxonomies.menu.label'),
            'icon'    => 'tag',
            'menu'    => true,
            'link'    => Taxonomies::taxonomiesPanelPath(),
            'current' => Taxonomies::taxonomiesPanelCurrent(),
        ],
    ],
    'blueprints' => [
        'pages/taxonomies'   => require __DIR__ . '/blueprints/pages/taxonomies.php',
        'sections/terms'     => __DIR__ . '/blueprints/sections/terms.yml',
        'taxonomies/default' => __DIR__ . '/blueprints/taxonomies/default.yml',
    ],
    'pageModels' => Taxonomies::pageModels(),
    'fieldMethods' => require __DIR__ . '/config/fieldMethods.php',
    'hooks' => require __DIR__ . '/config/hooks.php',
    'routes' => require __DIR__ . '/config/routes.php',
    'pageMethods' => require __DIR__ . '/config/pageMethods.php',
    'pagesMethods' => require __DIR__ . '/config/pagesMethods.php',
    'siteMethods' => require __DIR__ . '/config/siteMethods.php',
    'translations' => [
        'en' => require __DIR__ . '/translations/en.php',
        'cs' => require __DIR__ . '/translations/cs.php',
    ],
]);
