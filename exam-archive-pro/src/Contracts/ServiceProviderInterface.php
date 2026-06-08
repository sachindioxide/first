<?php
/**
 * Service provider interface.
 *
 * Each plugin phase (post types, admin UI, frontend, PDF viewer, etc.)
 * ships its own ServiceProvider that registers all phase-specific
 * services into the container. This keeps wiring co-located with the
 * code it wires and makes phases independently testable.
 *
 * @package ExamArchivePro\Contracts
 */

declare( strict_types=1 );

namespace ExamArchivePro\Contracts;

use ExamArchivePro\Container\Container;

interface ServiceProviderInterface {

	/**
	 * Register bindings into the container.
	 *
	 * Use $container->bind() or $container->singleton() here.
	 * Do NOT hook into WordPress in this method — defer that to boot().
	 *
	 * @param Container $container The plugin service container.
	 */
	public function register( Container $container ): void;

	/**
	 * Boot the service provider.
	 *
	 * Called after every provider has been registered. Safe to resolve
	 * services from the container and add WordPress hooks here.
	 *
	 * @param Container $container The plugin service container.
	 */
	public function boot( Container $container ): void;
}
