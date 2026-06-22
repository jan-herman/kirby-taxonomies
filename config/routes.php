<?php

use Kirby\Cms\App;

return function (App $kirby) {
    return [
        [
            'pattern' => $kirby->option('jan-herman.taxonomies.slug') . '(:all)',
            'language' => '*',
            'action' => function () {
                return false;
            }
        ]
    ];
};
