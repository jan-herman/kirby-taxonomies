<?php

use JanHerman\Taxonomies\Terms;
use Kirby\Cms\Page;
use Kirby\Content\Field;

/**
 * Custom methods for the `Kirby\Cms\Page` class.
 */
return [
    /**
     * Returns the terms field for a given taxonomy.
     */
    'termsField' => function (string $taxonomy): Field {
        /** @var Page $this */

        // check if default field exists
        $default_field = $this->content()->get($taxonomy);
        if ($default_field->exists()) {
            return $default_field;
        }

        static $field_names = [];

        $cache_key = $this->blueprint()->name() . ':' . $taxonomy;

        if (array_key_exists($cache_key, $field_names)) {
            return $this->content()->get($field_names[$cache_key]);
        }

        // find the field name by the custom "taxonomy" option
        $field_name = '';
        $fields = $this->blueprint()->fields();

        foreach ($fields as $key => $value) {
            if (isset($value['taxonomy']) && $value['taxonomy'] === $taxonomy) {
                $field_name = $key;
                break;
            }
        }

        $field_names[$cache_key] = $field_name;

        return $this->content()->get($field_name);
    },

    /**
     * Returns the terms collection for a given taxonomy.
     */
    'terms' => function (string $taxonomy): Terms {
        /** @var Page $this */
        return $this->termsField($taxonomy)->toTerms();
    },
];
