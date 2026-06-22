<?php

namespace JanHerman\Taxonomies\Models;

use Exception;
use JanHerman\Taxonomies\Terms;
use Kirby\Cms\Page;

/**
 * Represents a taxonomy term page.
 */
class Term extends Page
{
    /**
     * Returns the children terms as a `Terms` instance.
     */
    public function children(): Terms
    {
        return $this->children ??= Terms::factory($this->inventory()['children'], $this);
    }

    /**
     * Returns the parent Taxonomy of this term.
     *
     * @throws Exception If no parent taxonomy is found.
     */
    public function taxonomy(): Taxonomy
    {
        foreach ($this->parents() as $parent) {
            if ($parent instanceof Taxonomy) {
                return $parent;
            }
        }

        throw new Exception('Term has no parent taxonomy.');
    }

    /**
     * Returns the collection of child terms, filtered by template and published status.
     */
    public function terms(): Terms
    {
        return $this->children()
            ->template("{$this->uid()}-term")
            ->published();
    }
}
