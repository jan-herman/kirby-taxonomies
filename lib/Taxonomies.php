<?php

namespace JanHerman\Taxonomies;

use JanHerman\Taxonomies\Models\Taxonomies as TaxonomiesPage;
use JanHerman\Taxonomies\Models\Taxonomy;
use JanHerman\Taxonomies\Models\Term;
use Kirby\Cms\App;
use Kirby\Cms\Page;

/**
 * The main plugin class for the Taxonomies plugin.
 */
final class Taxonomies
{
    /**
     * Installs the Taxonomies plugin by registering the taxonomies page and the taxonomies.
     * This is called automatically called by a hook.
     */
    public static function install(): void
    {
        static::registerTaxonomiesPage();
        static::registerTaxonomies();
    }

    /**
     * Returns the Taxonomies page instance.
     */
    public static function page(): TaxonomiesPage
    {
        return App::instance()->page('page://taxonomies');
    }

    /**
     * Returns the path to the taxonomies page.
     */
    public static function taxonomiesPanelPath(): string
    {
        return static::page()->panel()->path();
    }

    /**
     * Returns whether the current request is on the taxonomies page.
     */
    public static function taxonomiesPanelCurrent(): bool
    {
        return str_contains(
            App::instance()->request()->path()->toString(),
            self::taxonomiesPanelPath()
        );
    }

    /**
     * Returns the page models for the Taxonomies plugin.
     */
    public static function pageModels(): array
    {
        $pageModels = [
            'taxonomies' => TaxonomiesPage::class,
            'taxonomy'   => Taxonomy::class,
            'term'       => Term::class,
        ];

        $kirby = kirby();
        $taxonomies = $kirby->blueprints('taxonomies');

        foreach ($taxonomies as $slug) {
            if ($slug === 'default') {
                continue;
            }

            $pageModels["{$slug}-term"] = Term::class;
        }

        return $pageModels;
    }

    /**
     * Creates the taxonomies page if it does not exist.
     */
    private static function registerTaxonomiesPage(): void
    {
        $kirby = kirby();

        if ($kirby->page('page://taxonomies')?->exists()) {
            return;
        }

        // create the page
        $kirby->impersonate(
            'kirby',
            fn () => $kirby->site()->createChild([
                'slug' => option('jan-herman.taxonomies.slug'),
                'template' => 'taxonomies',
                'content' => [
                    'uuid' => 'taxonomies',
                ]
            ])->changeStatus('unlisted')
        );
    }

    /**
     * Create the taxonomy pages if they do not exist and register the blueprints and page models.
     */
    private static function registerTaxonomies(): void
    {
        $kirby = kirby();
        $taxonomies = $kirby->blueprints('taxonomies');

        $page = static::page();
        $blueprints = [];

        foreach ($taxonomies as $slug) {
            if ($slug === 'default') {
                continue;
            }

            $taxonomy = $page->find($slug);

            if (!$taxonomy) {
                $taxonomy = $kirby->impersonate('kirby', fn (): Page => $page->createChild([
                    'slug' => $slug,
                    'template' => "taxonomy",
                    'content' => [
                        'uuid' => "taxonomy-{$slug}",
                    ]
                ])->changeStatus('unlisted'));
            }

            $blueprints["fields/taxonomies/{$slug}"] = $taxonomy->getPagesFieldBlueprint();
            $blueprints["fields/taxonomies/{$slug}/multiselect"] = $taxonomy->getMultiSelectFieldBlueprint();
            $blueprints["pages/{$slug}-term"] = $taxonomy->getTermBlueprint();
            $blueprints["sections/taxonomies/{$slug}-terms"] = $taxonomy->getTermsSectionBlueprint();
        }

        $kirby->extend([
            'blueprints' => $blueprints,
        ], $kirby->plugin('jan-herman/taxonomies'));
    }

    /**
     * Returns the root directory of the plugin.
     */
    public static function pluginRoot(): string
    {
        return dirname(__DIR__);
    }
}
