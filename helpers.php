<?php

use JanHerman\Taxonomies\Models\Taxonomies;
use JanHerman\Taxonomies\Models\Taxonomy;
use JanHerman\Taxonomies\Taxonomies as Plugin;

if (!function_exists('taxonomies')) {
    /**
     * Returns the main Taxonomies page instance.
     */
    function taxonomies(): Taxonomies
    {
        return Plugin::page();
    }
}

if (!function_exists('taxonomy')) {
    /**
     * Returns the taxonomy page instance for a given taxonomy or name.
     */
    function taxonomy(Taxonomy|string $taxonomy): ?Taxonomy
    {
        if ($taxonomy instanceof Taxonomy) {
            return $taxonomy;
        }

        return taxonomies()->find($taxonomy);
    }
}
