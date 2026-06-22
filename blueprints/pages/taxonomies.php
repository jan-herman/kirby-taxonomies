<?php

return function (): array {
    $columns = [];

    foreach (kirby()->blueprints('taxonomies') as $slug) {
        if ($slug === 'default') {
            continue;
        }

        $columns[] = [
            'width' => '1/2',
            'sections' =>  [
                "{$slug}_terms" => "sections/taxonomies/{$slug}-terms",
            ],
        ];
    }

    return [
        'title' => 'taxonomies.panel.label',
        'icon' => 'tag',
        'options' => [
            'create' => false,
            'preview' => false,
            'delete' => false,
            'changeSlug' => false,
            'changeStatus' => false,
            'duplicate' => false,
            'changeTitle' => false,
            'update' => false,
            'move' => false,
            'list' => false,
        ],
        'buttons' => [
            'languages' => true,
        ],
        'columns' => $columns,
    ];
};
