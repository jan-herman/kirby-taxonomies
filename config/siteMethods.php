<?php

/**
 * Custom methods for the `Kirby\Cms\Site` class.
 */

use JanHerman\Taxonomies\Models\Taxonomies;
use JanHerman\Taxonomies\Models\Taxonomy;

return [
    /**
     * Returns the taxonomies collection.
     */
    'taxonomies' => function (): Taxonomies {
        return taxonomies();
    },

	/**
	 * Returns a specific taxonomy page.
	 */
	'taxonomy' => function (string $taxonomy): Taxonomy {
		return $this->taxonomies()->find($taxonomy);
	},
];
