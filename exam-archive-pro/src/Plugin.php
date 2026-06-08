<?php
/**
 * Main Plugin class.
 *
 * Entry point for the plugin after the autoloader is confirmed. Owns:
 *  - The singleton instance (one boot per request).
 *  - The service container.
 *  - The ordered list of service providers.
 *  - Activation / deactivation logic.
 *
 * @package ExamArchivePro
 */

declare( strict_types=1 );

namespace ExamArchivePro;

use ExamArchivePro\Container\Container;
use ExamArchivePro\Contracts\ServiceProviderInterface;
use ExamArchivePro\Providers\CoreServiceProvider;

final class Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var self|null
	 */
	private static ?self $instance = null;

	/**
	 * The service container.
	 *
	 * @var Container
	 */
	private Container $container;

	/**
	 * Whether boot() has already been called.
	 *
	 * @var bool
	 */
	private bool $booted = false;

	/**
	 * Ordered list of service provider class names.
	 *
	 * Providers are registered then booted in this order.
	 * Phase-specific providers are appended here as each phase is built.
	 *
	 * @var array<int, class-string<ServiceProviderInterface>>
	 */
	private array $providers = [
		CoreServiceProvider::class,
		// Phase 2: PostTypesServiceProvider::class,
		// Phase 3: AdminServiceProvider::class,
		// Phase 4: FrontendServiceProvider::class,
		// Phase 5: PdfViewerServiceProvider::class,
		// Phase 6: MembershipServiceProvider::class,
		// Phase 7: DownloadsServiceProvider::class,
		// Phase 8: ReferralServiceProvider::class,
		// Phase 9: AnalyticsServiceProvider::class,
	];

	/**
	 * Private constructor — use getInstance().
	 */
	private function __construct() {
		$this->container = new Container();
	}

	/**
	 * Prevent cloning.
	 */
	private function __clone() {}

	/**
	 * Return (and lazily create) the singleton instance.
	 */
	public static function getInstance(): self {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Boot the plugin: register then boot every service provider.
	 *
	 * Idempotent — calling boot() more than once is a no-op.
	 */
	public function boot(): void {
		if ( $this->booted ) {
			return;
		}

		$this->booted = true;

		// Store the plugin instance itself in the container for providers
		// that need to cross-reference it.
		$this->container->instance( self::class, $this );

		// Two-pass provider boot: register all, then boot all.
		// This mirrors Laravel's provider lifecycle and guarantees that
		// every binding exists before any provider's boot() runs.
		$instantiated = [];

		foreach ( $this->providers as $provider_class ) {
			$provider = new $provider_class();
			$provider->register( $this->container );
			$instantiated[] = $provider;
		}

		foreach ( $instantiated as $provider ) {
			$provider->boot( $this->container );
		}
	}

	/**
	 * Plugin activation callback.
	 *
	 * Creates database tables, sets default options, flushes rewrite rules.
	 * Called by register_activation_hook() in the main plugin file.
	 */
	public function activate(): void {
		// Ensure the container is available for activation routines.
		if ( ! $this->booted ) {
			// Register-only pass (no WP hooks needed during activation).
			$this->container->instance( self::class, $this );
			foreach ( $this->providers as $provider_class ) {
				( new $provider_class() )->register( $this->container );
			}
		}

		// Set the installed version so we can run upgrade routines later.
		update_option( 'exam_archive_pro_version', EXAM_ARCHIVE_PRO_VERSION );

		// Post types are not registered at activation time, so we call
		// flush_rewrite_rules() after the next normal boot instead.
		update_option( 'exam_archive_pro_flush_rewrite', '1' );
	}

	/**
	 * Plugin deactivation callback.
	 */
	public function deactivate(): void {
		flush_rewrite_rules();
	}

	/**
	 * Expose the container for external use (e.g. add-ons, tests).
	 */
	public function getContainer(): Container {
		return $this->container;
	}
}
