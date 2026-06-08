<?php
/**
 * Core service provider.
 *
 * Registers fundamental, cross-cutting services that every other phase
 * depends on (e.g. asset management, template loader, admin notices).
 * Phase-specific providers (PostTypes, AdminUI, Frontend, …) are added
 * in later phases and listed in Plugin::$providers.
 *
 * @package ExamArchivePro\Providers
 */

declare( strict_types=1 );

namespace ExamArchivePro\Providers;

use ExamArchivePro\Container\Container;
use ExamArchivePro\Contracts\ServiceProviderInterface;

class CoreServiceProvider implements ServiceProviderInterface {

	/**
	 * Register core bindings.
	 *
	 * @param Container $container The plugin service container.
	 */
	public function register( Container $container ): void {
		/*
		 * Future phases will add their own service providers.
		 * Core bindings (AssetManager, TemplateLoader, etc.) will be
		 * registered here as each phase is built.
		 *
		 * Example pattern for future phases:
		 *
		 *   $container->singleton(
		 *       AssetManager::class,
		 *       static fn( Container $c ) => new AssetManager(
		 *           EXAM_ARCHIVE_PRO_URL . 'assets/',
		 *           EXAM_ARCHIVE_PRO_VERSION
		 *       )
		 *   );
		 */
	}

	/**
	 * Boot — add WordPress hooks that depend on registered services.
	 *
	 * @param Container $container The plugin service container.
	 */
	public function boot( Container $container ): void {
		// Load translated strings.
		add_action( 'init', [ $this, 'load_textdomain' ] );
	}

	/**
	 * Load the plugin text domain.
	 *
	 * @internal Hooked to `init`.
	 */
	public function load_textdomain(): void {
		load_plugin_textdomain(
			'exam-archive-pro',
			false,
			dirname( EXAM_ARCHIVE_PRO_BASENAME ) . '/languages'
		);
	}
}
