<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBS_Breadcrumbs extends ET_Builder_Module {
	public $slug       = 'dbs_breadcrumbs';
	public $vb_support = 'on';

	public $main_css_element = '%%order_class%%';

	protected $module_credits = array(
		'module_uri' => '',
		'author'     => 'Bartosz "Bart" Klemensowski',
		'author_uri' => 'https://skylandnj.com',
	);

	public function init() {
		$this->name = esc_html__( 'Breadcrumbs', 'divi-breadcrumbs-simplified' );

		$this->settings_modal_toggles = array(
			'general'  => array(
				'toggles' => array(
					'main_content' => esc_html__( 'Breadcrumb Settings', 'divi-breadcrumbs-simplified' ),
				),
			),
			'advanced' => array(
				'toggles' => array(
					'breadcrumb_module' => esc_html__( 'Breadcrumb Module', 'divi-breadcrumbs-simplified' ),
					'breadcrumb_text' => esc_html__( 'Breadcrumb Text', 'divi-breadcrumbs-simplified' ),
					'separator'       => esc_html__( 'Separator', 'divi-breadcrumbs-simplified' ),
				),
			),
		);

		$this->custom_css_fields = array(
			'crumbs'         => array(
				'label'    => esc_html__( 'Breadcrumb List', 'divi-breadcrumbs-simplified' ),
				'selector' => '.dbs-breadcrumbs',
			),
			'crumb_item'     => array(
				'label'    => esc_html__( 'Breadcrumb Item', 'divi-breadcrumbs-simplified' ),
				'selector' => '.dbs-breadcrumbs__item',
			),
			'crumb_link'     => array(
				'label'    => esc_html__( 'Breadcrumb Link', 'divi-breadcrumbs-simplified' ),
				'selector' => '.dbs-breadcrumbs__link',
			),
			'current_crumb'  => array(
				'label'    => esc_html__( 'Current Breadcrumb', 'divi-breadcrumbs-simplified' ),
				'selector' => '.dbs-breadcrumbs__current',
			),
			'separator'      => array(
				'label'    => esc_html__( 'Separator', 'divi-breadcrumbs-simplified' ),
				'selector' => '.dbs-breadcrumbs__separator',
			),
			'home_icon'      => array(
				'label'    => esc_html__( 'Home Icon', 'divi-breadcrumbs-simplified' ),
				'selector' => '.dbs-breadcrumbs__home-icon',
			),
		);
	}

	public function get_fields() {
		return array(
			'include_home'     => array(
				'label'            => esc_html__( 'Include Home Page', 'divi-breadcrumbs-simplified' ),
				'type'             => 'yes_no_button',
				'option_category'  => 'basic_option',
				'options'          => array(
					'on'  => esc_html__( 'Yes', 'divi-breadcrumbs-simplified' ),
					'off' => esc_html__( 'No', 'divi-breadcrumbs-simplified' ),
				),
				'default'          => 'on',
				'toggle_slug'      => 'main_content',
				'computed_affects' => array( 'breadcrumb_preview' ),
			),
			'home_text'        => array(
				'label'            => esc_html__( 'Home Page Text', 'divi-breadcrumbs-simplified' ),
				'type'             => 'text',
				'option_category'  => 'basic_option',
				'default'          => esc_html__( 'Home', 'divi-breadcrumbs-simplified' ),
				'toggle_slug'      => 'main_content',
				'computed_affects' => array( 'breadcrumb_preview' ),
				'show_if'          => array(
					'include_home' => 'on',
					'home_as_icon' => 'off',
				),
			),
			'home_as_icon'     => array(
				'label'            => esc_html__( 'Use Home Icon', 'divi-breadcrumbs-simplified' ),
				'type'             => 'yes_no_button',
				'option_category'  => 'basic_option',
				'options'          => array(
					'off' => esc_html__( 'No', 'divi-breadcrumbs-simplified' ),
					'on'  => esc_html__( 'Yes', 'divi-breadcrumbs-simplified' ),
				),
				'default'          => 'off',
				'toggle_slug'      => 'main_content',
				'show_if'          => array(
					'include_home' => 'on',
				),
				'computed_affects' => array( 'breadcrumb_preview' ),
			),
			'clickable_pages'  => array(
				'label'            => esc_html__( 'Make Pages Clickable', 'divi-breadcrumbs-simplified' ),
				'type'             => 'yes_no_button',
				'option_category'  => 'basic_option',
				'options'          => array(
					'on'  => esc_html__( 'Yes', 'divi-breadcrumbs-simplified' ),
					'off' => esc_html__( 'No', 'divi-breadcrumbs-simplified' ),
				),
				'default'          => 'on',
				'toggle_slug'      => 'main_content',
				'computed_affects' => array( 'breadcrumb_preview' ),
			),
			'separator'        => array(
				'label'            => esc_html__( 'Separator Character', 'divi-breadcrumbs-simplified' ),
				'type'             => 'text',
				'option_category'  => 'basic_option',
				'default'          => '>',
				'toggle_slug'      => 'main_content',
				'computed_affects' => array( 'breadcrumb_preview' ),
			),
			'hide_current_page' => array(
				'label'            => esc_html__( 'Hide Current Page', 'divi-breadcrumbs-simplified' ),
				'type'             => 'yes_no_button',
				'option_category'  => 'basic_option',
				'options'          => array(
					'off' => esc_html__( 'No', 'divi-breadcrumbs-simplified' ),
					'on'  => esc_html__( 'Yes', 'divi-breadcrumbs-simplified' ),
				),
				'default'          => 'off',
				'toggle_slug'      => 'main_content',
				'computed_affects' => array( 'breadcrumb_preview' ),
			),
			'breadcrumb_preview' => array(
				'type'                => 'computed',
				'computed_callback'   => array( 'DBS_Breadcrumbs', 'render_computed_breadcrumbs' ),
				'computed_depends_on' => array(
					'include_home',
					'home_text',
					'home_as_icon',
					'clickable_pages',
					'separator',
					'hide_current_page',
					'background_layout',
					'text_orientation',
				),
				'computed_minimum'    => array(
					'include_home',
					'clickable_pages',
					'separator',
					'hide_current_page',
					'background_layout',
					'text_orientation',
				),
			),
		);
	}

	public function get_advanced_fields_config() {
		return array(
			'fonts'                 => array(
				'item'      => array(
					'label'       => esc_html__( 'Breadcrumb Text', 'divi-breadcrumbs-simplified' ),
					'css'         => array(
						'main'      => "{$this->main_css_element} .dbs-breadcrumbs__item, {$this->main_css_element} .dbs-breadcrumbs__link",
						'important' => 'all',
					),
					'tab_slug'    => 'advanced',
					'toggle_slug' => 'breadcrumb_text',
					'hide_text_align' => true,
					'line_height' => array(
						'default' => '1.4em',
					),
				),
				'separator' => array(
					'label'       => esc_html__( 'Separator', 'divi-breadcrumbs-simplified' ),
					'css'         => array(
						'main' => "{$this->main_css_element} .dbs-breadcrumbs__separator",
					),
					'tab_slug'    => 'advanced',
					'toggle_slug' => 'separator',
					'hide_font_size' => true,
					'hide_letter_spacing' => true,
					'hide_line_height' => true,
					'hide_text_align' => true,
					'hide_text_shadow' => true,
				),
			),
			'text'                  => array(
				'use_background_layout' => true,
				'css' => array(
					'main'             => "{$this->main_css_element} .dbs-breadcrumbs",
					'text_orientation' => "{$this->main_css_element} .dbs-breadcrumbs",
				),
				'options' => array(
					'background_layout' => array(
						'default'     => 'light',
						'tab_slug'    => 'advanced',
						'toggle_slug' => 'breadcrumb_module',
					),
					'text_orientation' => array(
						'default'     => 'left',
						'tab_slug'    => 'advanced',
						'toggle_slug' => 'breadcrumb_module',
					),
				),
			),
			'background'            => array(
				'css' => array(
					'main' => "{$this->main_css_element} .dbs-breadcrumbs",
				),
			),
			'borders'               => array(
				'default' => array(
					'css' => array(
						'main' => "{$this->main_css_element} .dbs-breadcrumbs",
					),
				),
			),
			'box_shadow'            => array(
				'default' => array(
					'css' => array(
						'main' => "{$this->main_css_element} .dbs-breadcrumbs",
					),
				),
			),
			'margin_padding'        => array(
				'css' => array(
					'main'      => "{$this->main_css_element} .dbs-breadcrumbs",
					'important' => 'all',
				),
			),
			'link_options'          => false,
			'button'                => false,
			'filters'               => false,
		);
	}

	/**
	 * Render callback for Divi computed preview.
	 *
	 * @param array $args Field values.
	 * @return string
	 */
	public static function render_computed_breadcrumbs( $args = array() ) {
		return self::render_breadcrumbs( $args );
	}

	public function render( $attrs, $content = null, $render_slug = '' ) {
		return self::render_breadcrumbs( $this->props );
	}

	/**
	 * Build and render the breadcrumb trail.
	 *
	 * @param array $props Module properties.
	 * @return string
	 */
	private static function render_breadcrumbs( $props ) {
		$props = wp_parse_args(
			(array) $props,
			array(
				'include_home'    => 'on',
				'home_text'       => __( 'Home', 'divi-breadcrumbs-simplified' ),
				'home_as_icon'    => 'off',
				'clickable_pages' => 'on',
				'separator'       => '>',
				'hide_current_page' => 'off',
				'background_layout' => 'light',
				'text_orientation'  => 'left',
			)
		);

		$items = self::get_breadcrumb_items( $props );

		if ( empty( $items ) ) {
			return '';
		}

		$separator = '' === trim( (string) $props['separator'] ) ? '>' : wp_strip_all_tags( (string) $props['separator'] );
		$background_layout = in_array( $props['background_layout'], array( 'dark', 'light' ), true ) ? $props['background_layout'] : 'light';
		$text_color        = 'dark' === $background_layout ? 'light' : 'dark';
		$alignment  = in_array( $props['text_orientation'], array( 'left', 'center', 'right', 'justified', 'justify' ), true ) ? $props['text_orientation'] : 'left';
		$alignment  = 'justify' === $alignment ? 'justified' : $alignment;
		$classes    = sprintf( 'dbs-breadcrumbs dbs-breadcrumbs--%1$s dbs-breadcrumbs--align-%2$s', $text_color, $alignment );
		$output     = '<nav class="dbs-breadcrumbs-wrap" aria-label="' . esc_attr__( 'Breadcrumbs', 'divi-breadcrumbs-simplified' ) . '">';
		$output    .= '<ol class="' . esc_attr( $classes ) . '" itemscope itemtype="https://schema.org/BreadcrumbList">';

		$total = count( $items );

		foreach ( $items as $index => $item ) {
			$position   = $index + 1;
			$is_current = $position === $total;
			$output    .= '<li class="dbs-breadcrumbs__item' . ( $is_current ? ' dbs-breadcrumbs__current' : '' ) . '" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';

			if ( ! empty( $item['url'] ) && ! $is_current && 'on' === $props['clickable_pages'] ) {
				$output .= '<a class="dbs-breadcrumbs__link" itemprop="item" href="' . esc_url( $item['url'] ) . '"><span itemprop="name">' . $item['label'] . '</span></a>';
			} else {
				$output .= '<span itemprop="name">' . $item['label'] . '</span>';
			}

			$output .= '<meta itemprop="position" content="' . esc_attr( (string) $position ) . '" />';
			$output .= '</li>';

			if ( $position < $total ) {
				$output .= '<li class="dbs-breadcrumbs__separator" aria-hidden="true">' . esc_html( $separator ) . '</li>';
			}
		}

		$output .= '</ol></nav>';

		return $output;
	}

	/**
	 * Get normalized breadcrumb items.
	 *
	 * @param array $props Module properties.
	 * @return array
	 */
	private static function get_breadcrumb_items( $props ) {
		$items = array();

		if ( 'on' === $props['include_home'] ) {
			$home_label = 'on' === $props['home_as_icon'] ? self::get_home_icon() : esc_html( '' === trim( (string) $props['home_text'] ) ? __( 'Home', 'divi-breadcrumbs-simplified' ) : $props['home_text'] );
			$items[]    = array(
				'label' => $home_label,
				'url'   => home_url( '/' ),
			);
		}

		if ( is_front_page() ) {
			return $items;
		}

		if ( is_home() ) {
			$page_for_posts = (int) get_option( 'page_for_posts' );
			$label          = $page_for_posts ? get_the_title( $page_for_posts ) : __( 'Blog', 'divi-breadcrumbs-simplified' );
			self::maybe_add_current( $items, $label, $props );
			return $items;
		}

		if ( is_page() ) {
			$post = get_queried_object();
			if ( $post instanceof WP_Post ) {
				$ancestors = array_reverse( get_post_ancestors( $post ) );
				foreach ( $ancestors as $ancestor_id ) {
					$items[] = array(
						'label' => esc_html( get_the_title( $ancestor_id ) ),
						'url'   => get_permalink( $ancestor_id ),
					);
				}
				self::maybe_add_current( $items, get_the_title( $post ), $props );
			}
			return $items;
		}

		if ( is_singular() ) {
			$post = get_queried_object();
			if ( $post instanceof WP_Post ) {
				if ( 'post' === get_post_type( $post ) ) {
					$categories = get_the_category( $post->ID );
					if ( ! empty( $categories ) ) {
						$category = $categories[0];
						$parents  = array_reverse( get_ancestors( $category->term_id, 'category', 'taxonomy' ) );
						foreach ( $parents as $parent_id ) {
							$term    = get_category( $parent_id );
							$items[] = array(
								'label' => esc_html( $term->name ),
								'url'   => self::get_safe_term_link( $term ),
							);
						}
						$items[] = array(
							'label' => esc_html( $category->name ),
							'url'   => self::get_safe_term_link( $category ),
						);
					}
				} else {
					$post_type = get_post_type_object( get_post_type( $post ) );
					if ( $post_type && ! empty( $post_type->has_archive ) ) {
						$items[] = array(
							'label' => esc_html( $post_type->labels->name ),
							'url'   => get_post_type_archive_link( $post_type->name ),
						);
					}
				}

				self::maybe_add_current( $items, get_the_title( $post ), $props );
			}
			return $items;
		}

		if ( is_category() || is_tag() || is_tax() ) {
			$term = get_queried_object();
			if ( $term instanceof WP_Term ) {
				$parents = array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) );
				foreach ( $parents as $parent_id ) {
					$parent  = get_term( $parent_id, $term->taxonomy );
					$items[] = array(
						'label' => esc_html( $parent->name ),
						'url'   => self::get_safe_term_link( $parent ),
					);
				}
				self::maybe_add_current( $items, $term->name, $props );
			}
			return $items;
		}

		if ( is_post_type_archive() ) {
			$post_type = get_queried_object();
			$label     = is_object( $post_type ) && isset( $post_type->labels->name ) ? $post_type->labels->name : post_type_archive_title( '', false );
			self::maybe_add_current( $items, $label, $props );
			return $items;
		}

		if ( is_search() ) {
			self::maybe_add_current( $items, sprintf( __( 'Search results for "%s"', 'divi-breadcrumbs-simplified' ), get_search_query() ), $props );
			return $items;
		}

		if ( is_author() ) {
			$author = get_queried_object();
			$name   = $author instanceof WP_User ? $author->display_name : get_the_author();
			self::maybe_add_current( $items, sprintf( __( 'Posts by %s', 'divi-breadcrumbs-simplified' ), $name ), $props );
			return $items;
		}

		if ( is_day() ) {
			$items[] = array(
				'label' => esc_html( get_the_time( 'Y' ) ),
				'url'   => get_year_link( get_the_time( 'Y' ) ),
			);
			$items[] = array(
				'label' => esc_html( get_the_time( 'F' ) ),
				'url'   => get_month_link( get_the_time( 'Y' ), get_the_time( 'm' ) ),
			);
			self::maybe_add_current( $items, get_the_time( 'j' ), $props );
			return $items;
		}

		if ( is_month() ) {
			$items[] = array(
				'label' => esc_html( get_the_time( 'Y' ) ),
				'url'   => get_year_link( get_the_time( 'Y' ) ),
			);
			self::maybe_add_current( $items, get_the_time( 'F' ), $props );
			return $items;
		}

		if ( is_year() ) {
			self::maybe_add_current( $items, get_the_time( 'Y' ), $props );
			return $items;
		}

		if ( is_404() ) {
			self::maybe_add_current( $items, __( 'Error 404', 'divi-breadcrumbs-simplified' ), $props );
			return $items;
		}

		self::maybe_add_current( $items, wp_get_document_title(), $props );

		return $items;
	}

	/**
	 * Add the current item only when enabled.
	 *
	 * @param array  $items Breadcrumb items.
	 * @param string $label Current item label.
	 * @param array  $props Module properties.
	 * @return void
	 */
	private static function maybe_add_current( &$items, $label, $props ) {
		if ( 'on' === $props['hide_current_page'] ) {
			return;
		}

		$label = wp_strip_all_tags( (string) $label );

		if ( '' === $label ) {
			return;
		}

		$items[] = array(
			'label' => esc_html( $label ),
			'url'   => '',
		);
	}

	/**
	 * Return a term URL without leaking WP_Error objects into render output.
	 *
	 * @param WP_Term|int $term Term object or ID.
	 * @return string
	 */
	private static function get_safe_term_link( $term ) {
		$link = get_term_link( $term );

		if ( is_wp_error( $link ) ) {
			return '';
		}

		return $link;
	}

	/**
	 * Return the inline home icon markup.
	 *
	 * @return string
	 */
	private static function get_home_icon() {
		return '<svg class="dbs-breadcrumbs__home-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 11.5 12 4l9 7.5v8a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1v-8Z"/></svg><span class="screen-reader-text">' . esc_html__( 'Home', 'divi-breadcrumbs-simplified' ) . '</span>';
	}
}

new DBS_Breadcrumbs();
