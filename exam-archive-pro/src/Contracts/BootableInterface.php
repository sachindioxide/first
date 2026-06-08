<?php
/**
 * Bootable interface.
 *
 * Any class that needs to register WordPress hooks after the container
 * has been fully populated should implement this interface. The Plugin
 * class calls boot() on every registered bootable service.
 *
 * @package ExamArchivePro\Contracts
 */

declare( strict_types=1 );

namespace ExamArchivePro\Contracts;

interface BootableInterface {

	/**
	 * Register WordPress hooks and perform any deferred initialization.
	 *
	 * Called once, after all service providers have registered their
	 * bindings into the container.
	 */
	public function boot(): void;
}
