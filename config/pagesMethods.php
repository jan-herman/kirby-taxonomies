<?php

use JanHerman\Taxonomies\Terms;
use Kirby\Cms\Pages;
use Kirby\Toolkit\A;

/**
 * Custom methods for the `Kirby\Cms\Pages` class.
 */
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
    ): Pages {
        /** @var Pages $this */

        if ($uuids instanceof Terms) {
            $uuids = $uuids->pluck('uuid');
        }

        $uuids = A::wrap($uuids);
        $uuidsCount = count($uuids);

        return $this->filter(function ($page) use ($taxonomy, $uuids, $uuidsCount, $all): bool {
            $pageUuids = $page->terms($taxonomy)->uuids();
            // $pageUuids = $page->termsField($taxonomy)->toTermUuids();

            if ($all) {
                return count(array_intersect($pageUuids, $uuids)) === $uuidsCount;
            } else {
                return count(array_intersect($pageUuids, $uuids)) > 0;
            }
        });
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
    ): Pages {
        /** @var Pages $this */

        if ($slugs instanceof Terms) {
            return $this->filterByTermUuids($taxonomy, $slugs, $all);
        }

        $slugs = A::wrap($slugs);
        $terms = taxonomy($taxonomy)?->terms();

        if ($terms === null) {
            return $this;
        }

        $uuids = array_map(fn ($slug) => $terms->findBy('slug', $slug)?->uuid()->id(), $slugs);
        $uuids = array_filter($uuids);

        return $this->filterByTermUuids($taxonomy, $uuids, $all);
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
