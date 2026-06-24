<?php

use JanHerman\Taxonomies\Terms;
use Kirby\Cms\Pages;
use Kirby\Toolkit\A;

/**
 * Custom methods for the `Kirby\Cms\Pages` class.
 */
$filterByTermUuids = function (
    Pages $pages,
    string $taxonomy,
    Terms|string|array $uuids,
    bool $all = false,
    bool $exclude = false
): Pages {
    if ($uuids instanceof Terms) {
        $uuids = $uuids->uuids();
    }

    $uuids = array_values(array_filter(array_map(function ($uuid): string {
        if (is_object($uuid) && method_exists($uuid, 'id')) {
            $uuid = $uuid->id();
        }

        return str_replace('page://', '', (string)$uuid);
    }, A::wrap($uuids))));

    $uuidsLookup = array_fill_keys($uuids, true);
    $uuidsCount = count($uuidsLookup);

    if ($uuidsCount === 0) {
        $matches = $all;

        return ($exclude ? !$matches : $matches) ? $pages->clone() : new Pages();
    }

    return $pages->filter(function ($page) use ($taxonomy, $uuidsLookup, $uuidsCount, $all, $exclude): bool {
        $pageUuids = $page->termsField($taxonomy)->toTermUuids();
        $matches = false;

        if ($all) {
            $matchCount = 0;

            foreach ($pageUuids as $uuid) {
                if (isset($uuidsLookup[$uuid]) && ++$matchCount === $uuidsCount) {
                    $matches = true;
                    break;
                }
            }
        } else {
            foreach ($pageUuids as $uuid) {
                if (isset($uuidsLookup[$uuid])) {
                    $matches = true;
                    break;
                }
            }
        }

        return $exclude ? !$matches : $matches;
    });
};

$filterByTermSlugs = function (
    Pages $pages,
    string $taxonomy,
    Terms|string|array $slugs,
    bool $all = false,
    bool $exclude = false
) use ($filterByTermUuids): Pages {
    if ($slugs instanceof Terms) {
        return $filterByTermUuids($pages, $taxonomy, $slugs, $all, $exclude);
    }

    $slugs = A::wrap($slugs);
    $terms = taxonomy($taxonomy)?->terms();

    if ($terms === null) {
        return $pages;
    }

    $uuids = array_map(fn ($slug) => $terms->findBy('slug', $slug)?->uuid()->id(), $slugs);
    $uuids = array_filter($uuids);

    return $filterByTermUuids($pages, $taxonomy, $uuids, $all, $exclude);
};

return [
    /**
     * Filter the pages by the given taxonomy uuid(s).
     *
     * @param string $taxonomy The taxonomy slug.
     * @param Terms|array<string>|string $uuids The taxonomy uuids.
     * @param bool $all Whether to filter by all uuids or any of them.
     * @return Pages The filtered pages.
     */
    'filterByTermUuids' => function (
        string $taxonomy,
        Terms|string|array $uuids,
        bool $all = false
    ) use ($filterByTermUuids): Pages {
        /** @var Pages $this */

        return $filterByTermUuids($this, $taxonomy, $uuids, $all);
    },

    /**
     * Filter the pages by the given taxonomy slug(s).
     *
     * @param string $taxonomy The taxonomy slug.
     * @param Terms|string|array $terms The taxonomy slugs.
     * @param bool $all Whether to filter by all slugs or any of them.
     * @return Pages The filtered pages.
     */
    'filterByTermSlugs' => function (
        string $taxonomy,
        Terms|string|array $slugs,
        bool $all = false
    ) use ($filterByTermSlugs): Pages {
        /** @var Pages $this */

        return $filterByTermSlugs($this, $taxonomy, $slugs, $all);
    },

    /**
     * Filter the pages by the given taxonomy terms. (Alias for `filterByTermSlugs`)
     *
     * @param string $taxonomy The taxonomy slug.
     * @param Terms|string|array $terms The taxonomy terms or their slugs.
     * @param bool $all Whether to filter by all terms or any of them.
     * @return Pages The filtered pages.
     */
    'filterByTerms' => function (
        string $taxonomy,
        Terms|string|array $terms,
        bool $all = false
    ): Pages {
        return $this->filterByTermSlugs($taxonomy, $terms, $all);
    },

    /**
     * Exclude pages by the given taxonomy terms.
     *
     * @param string $taxonomy The taxonomy slug.
     * @param Terms|string|array $terms The taxonomy terms or their slugs.
     * @param bool $all Whether to exclude pages matching all terms or any of them.
     * @return Pages The filtered pages.
     */
    'excludeByTerms' => function (
        string $taxonomy,
        Terms|string|array $terms,
        bool $all = false
    ) use ($filterByTermSlugs): Pages {
        /** @var Pages $this */

        return $filterByTermSlugs($this, $taxonomy, $terms, $all, true);
    },

    /**
     * Get the terms used on the pages for a given taxonomy.
     *
     * @param string $taxonomy The taxonomy slug.
     * @return Terms The terms used on the pages.
     */
    'terms' => function (string $taxonomy): Terms {
        /** @var Pages $this */

        $termsUsed = Terms::factory([]);

        foreach ($this as $page) {
            $termsUsed->add($page->terms($taxonomy));
        }

        return taxonomy($taxonomy)?->isSortable()
			? $termsUsed->sortBy('num', 'asc')
			: $termsUsed->sortBy('title', 'asc');
    }
];
