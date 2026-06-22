<?php

namespace JanHerman\Taxonomies;

use Kirby\Cms\PageBlueprint;
use Kirby\Toolkit\I18n;
use Kirby\Toolkit\Str;

/**
 * A custom blueprint for taxonomy pages.
 */
class TaxonomyBlueprint extends PageBlueprint
{
    /**
     * Loads the blueprint for a taxonomy page and supports unsupported properties.
     */
    public static function load(string $name): array
    {
        // repeat the parent method but translate the title based on user language
        $props = static::find($name);

		// inject the filename as name if no name is set
		$props['name'] ??= $name;

		// normalize the title
		$title = $props['title'] ?? Str::label($props['name']);

		// translate the title
        $user_language = kirby()->user()?->language();
		$props['title'] = I18n::translate($title, null, $user_language) ?? $title;

        // always extend the default taxonomy blueprint
        $props['extends'] = 'taxonomies/default';
        $props['sortable'] = $props['sortable'] ?? true;

        // taxonomy blueprints must not define any of these
        unset($props['sections']);
        unset($props['columns']);
        unset($props['tabs']);
        unset($props['preset']);

        // move fields to termFields, so we can make it available
        // for the term blueprints but prevent the fields from
        // appearing in the taxonomy blueprint
        $props['termFields'] = $props['fields'] ?? null;
        unset($props['fields']);

        // assign corrrect template to the terms section
        $props['sections'] = [
			'terms' => [
				'templates' => [Str::after($name, '/') . '-term'],
                'sortable' => $props['sortable'],
				'sortBy' => r($props['sortable'] === false, 'title asc'),
			],
		];

        return $props;
    }
}
