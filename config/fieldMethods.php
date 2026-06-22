<?php

use JanHerman\Taxonomies\Terms;
use Kirby\Content\Field;

/**
 * Custom methods for the `Kirby\Content\Field` class.
 */
return [
    /**
     * Returns the terms collection for a given taxonomy field.
     */
    'toTerms' => function (Field $field): Terms {
        if (str_contains($field->value(), ',')) {
            $terms = $field->toPages(',');
        } else {
            $terms = $field->toPages();
        }

        return (new Terms(parent: $field->parent()))->add($terms);
    },

    /**
     * Returns the UUIDs of the terms in the field as plain strings.
     */
    'toTermUuids' => function (Field $field): array {
        if (str_contains($field->value(), ',')) {
            $uuids = $field->split(',');
        } else {
            $uuids = $field->yaml();
        }

        return array_map(
            fn ($uuid) => str_replace('page://', '', $uuid),
            $uuids
        );
    }
];
