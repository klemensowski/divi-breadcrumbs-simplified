<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DBS_Extension extends DiviExtension {
	/**
	 * Extension text domain.
	 *
	 * @var string
	 */
	public $gettext_domain = 'divi-breadcrumbs-simplified';

	/**
	 * Extension name.
	 *
	 * @var string
	 */
	public $name = 'divi-breadcrumbs-simplified';

	/**
	 * Extension version.
	 *
	 * @var string
	 */
	public $version = DBS_PLUGIN_VERSION;

	/**
	 * Extension bootstrap.
	 *
	 * @param string $name Extension name.
	 * @param array  $args Extension arguments.
	 */
	public function __construct( $name = 'divi-breadcrumbs-simplified', $args = array() ) {
		$this->plugin_dir     = plugin_dir_path( __FILE__ );
		$this->plugin_dir_url = plugin_dir_url( $this->plugin_dir );

		parent::__construct( $name, $args );
	}
}

new DBS_Extension();
