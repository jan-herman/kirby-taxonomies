<?php

namespace JanHerman\Taxonomies\Models;

use JanHerman\Taxonomies\TaxonomyBlueprint;
use JanHerman\Taxonomies\Terms;
use Kirby\Cms\Html;
use Kirby\Cms\Page;
use Kirby\Content\Field;
use Kirby\Toolkit\I18n;

/**
 * Represents a taxonomy in the Taxonomies plugin.
 */
class Taxonomy extends Page
{
    protected bool $isSortable;

    /**
     * Taxonomies use a custom blueprint to define the fields for the terms,
     * which is why we need to return a custom instance of `TaxonomyBlueprint`.
     */
    public function blueprint(): TaxonomyBlueprint
    {
        return $this->blueprint ??= TaxonomyBlueprint::factory(
            'taxonomies/' . $this->slug(),
            null,
            $this
        );
    }

    /**
     * Returns the children terms as a `Terms` instance.
     */
    public function children(): Terms
    {
        return $this->children ??= Terms::factory($this->inventory()['children'], $this);
    }

    /**
     * Returns the blueprint for the taxonomy field to be used in the Kirby panel.
     */
    public function getPagesFieldBlueprint(): array
    {
        $sortByQuery = $this->isSortable() === false ? ".sortBy('title', 'asc')" : "";

        return [
            'type' => 'pages',
            'taxonomy' => $this->slug(), // custom option to identify the taxonomy field
            'query' => "kirby.page('{$this->uuid()}').children" . $sortByQuery,
            'empty' => 'taxonomies.terms.empty',
            'label' => $this->title()->toString(),
            'templates' => ["{$this->uid()}-term"],
            'subpages' => $this->blueprint()->hierarchical() ? true : false,
            'translate' => false,
            'help' => "{< kirby.page('{$this->uuid()}').getEditLink >}",
        ];
    }

    /**
     * Returns the blueprint for the taxonomy field to be used in the Kirby panel.
     */
    public function getMultiSelectFieldBlueprint(): array
    {
        return [
            'type' => 'multiselect',
            'taxonomy' => $this->slug(), // custom option to identify the taxonomy field
            'options' => [
                'type' => 'query',
                'query' => "kirby.page('{$this->uuid()}').terms",
                'text' => '{{ page.title.toString }}',
                'value' => '{{ page.uuid }}',
            ],
            'label' => $this->title()->toString(),
            'icon' => $this->blueprint()->icon() ?? 'tag',
            'translate' => false,
            'help' => "{< kirby.page('{$this->uuid()}').getEditLink >}",
        ];
    }

    /**
     * Returns the link to the taxonomy page
     */
    public function getEditLink(): string
    {
        $user_language = kirby()->user()?->language();

        $replace = [
            'attr' => Html::attr([
                'href' => ltrim($this->panel()->url(true), '/'),
                'onclick' => 'panel.app.$go(this.href); return false;',
                'class' => 'taxonomies-term-edit-link',
            ]),
            'title' => $this->title()->toString(),
            'icon' => '<svg aria-hidden="true" data-type="edit-line" class="k-icon"><use xlink:href="#icon-edit-line"></use></svg>',
        ];

        return I18n::template('taxonomies.terms.help', $replace, null, $user_language);
    }

    /**
     * Returns the blueprint definition for an individual term page.
     */
    public function getTermBlueprint(): array
    {
        $blueprint = $this->blueprint();
        $fields = $blueprint->termFields();
        $files = $blueprint->files();
        $hierarchical = $blueprint->hierarchical();
        $sortable = $blueprint->sortable();
        $icon = $blueprint->icon() ?? 'tag';

        $columns = [
            'main' => [
                'width' => '2/3',
                'fields' => (!empty($fields) && is_array($fields))
                    ? $fields
                    : ['placeholder' => ['type' => 'gap']],
            ],
        ];

        if ($files || $hierarchical) {
            $columns['sidebar'] = [
                'width' => '1/3',
                'sections' => [],
            ];

            if ($hierarchical) {
                $columns['sidebar']['sections']['terms'] = [
                    'extends' => 'sections/terms',
                    'templates' => ["{$this->uid()}-term"],
                    'sortable' => $sortable,
					'sortBy' => r($sortable === false, 'title asc'),
                ];
            }

            if ($files !== false && $files !== null) {
                $columns['sidebar']['sections']['files'] = (is_array($files) || is_string($files))
                    ? $files
                    : [
                        'type' => 'files',
                        'label' => 'Files',
                    ];
            }
        }

        return [
            'title' => 'taxonomies.term.title',
            'icon' => $icon,
            'num' => r($sortable, 'default', 'zero'),
            'image' => [
                'back' => 'var(--jh-item-image-color-bg)',
                'color' => 'var(--jh-item-image-color)',
                'query' => false,
            ],
            'create' => [
                'redirect' => false,
                'status' => 'unlisted',
            ],
            'options' => [
                'move' => false,
                'preview' => false,
            ],
            'status' => [
                'draft' => [
                    'label' => 'taxonomies.term.status.draft.label',
                    'text' => 'taxonomies.term.status.draft.description',
                ],
                'unlisted' => [
                    'label' => 'taxonomies.term.status.unlisted.label',
                    'text' => 'taxonomies.term.status.unlisted.description',
                ],
                'listed' => [
                    'label' => 'taxonomies.term.status.listed.label',
                    'text' => 'taxonomies.term.status.listed.description',
                ],
            ],
            'buttons' => [
                'changeSlug' => [
                    'dialog' => '{{ page.panel.url(true) }}/changeTitle?select=slug',
                    'text' => 'taxonomies.term.changeSlug',
                    'icon' => 'url',
                ],
                'delete' => [
                    'dialog' => '{{ page.panel.url(true) }}/delete',
                    'text' => 'delete',
                    'icon' => 'trash',
                    'theme' => 'negative-icon',

                ],
                'languages' => true,
                'status' => true,
            ],
            'columns' => $columns,
        ];
    }

    /**
     * Returns the blueprint for the section displaying all terms of the taxonomy.
     */
    public function getTermsSectionBlueprint(): array
    {
        return [
            'extends'   => 'sections/terms',
            'label'     => $this->title()->toString(),
            'templates' => ["{$this->uid()}-term"],
            'parent'    => "kirby.page('{$this->uuid()}')",
            'sortable'  => $this->isSortable(),
			'sortBy'    => r($this->isSortable() === false, 'title asc'),
        ];
    }

    /**
     * Returns whether the taxonomy is sortable.
     */
    public function isSortable(): bool
	{
		return $this->isSortable ??= $this->blueprint()->sortable();
	}

    /**
     * Returns a collection of all published terms of the taxonomy.
     */
    public function terms(): Terms
    {
        $terms = $this->index()
			->template("{$this->uid()}-term")
			->published();

		if ($this->isSortable() === false) {
			$terms = $terms->sortBy('title', 'asc');
		}

		return $terms;
    }

    /**
     * Returns the title field for the taxonomy using the blueprint-defined title.
     */
    public function title(): Field
    {
        return new Field($this, 'title', $this->blueprint()->title());
    }
}
