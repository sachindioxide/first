<?php
/**
 * Service container.
 *
 * A minimal PSR-11-inspired dependency injection container.
 *
 * Supports:
 *  - bind()      : factory — a new instance is created on every resolve().
 *  - singleton() : resolved once; the same instance is returned thereafter.
 *  - instance()  : registers an already-constructed object.
 *  - make()      : alias for resolve(), public API.
 *  - has()       : checks whether an abstract is registered.
 *
 * We deliberately avoid pulling in a full DI library (e.g. PHP-DI or
 * Pimple) to keep the plugin self-contained and avoid version conflicts
 * with other WordPress plugins that may bundle the same library.
 *
 * @package ExamArchivePro\Container
 */

declare( strict_types=1 );

namespace ExamArchivePro\Container;

use Closure;
use InvalidArgumentException;
use RuntimeException;

class Container {

	/**
	 * Registered factory bindings.
	 *
	 * @var array<string, Closure>
	 */
	private array $bindings = [];

	/**
	 * Singleton definitions (closures not yet resolved).
	 *
	 * @var array<string, Closure>
	 */
	private array $singletons = [];

	/**
	 * Already-resolved singleton instances.
	 *
	 * @var array<string, mixed>
	 */
	private array $resolved = [];

	/**
	 * Bind a factory closure for the given abstract.
	 *
	 * Each call to resolve() / make() will invoke the closure and return
	 * a fresh instance.
	 *
	 * @param string  $abstract Identifier (typically a fully-qualified class or interface name).
	 * @param Closure $factory  Factory closure — receives $this Container as its only argument.
	 */
	public function bind( string $abstract, Closure $factory ): void {
		$this->bindings[ $abstract ] = $factory;
	}

	/**
	 * Bind a closure that is resolved only once; subsequent calls return
	 * the cached instance.
	 *
	 * @param string  $abstract Identifier.
	 * @param Closure $factory  Factory closure — receives $this Container.
	 */
	public function singleton( string $abstract, Closure $factory ): void {
		$this->singletons[ $abstract ] = $factory;
	}

	/**
	 * Register an already-constructed instance as a singleton.
	 *
	 * @param string $abstract  Identifier.
	 * @param mixed  $instance  The pre-built instance to store.
	 */
	public function instance( string $abstract, mixed $instance ): void {
		$this->resolved[ $abstract ] = $instance;
	}

	/**
	 * Resolve and return a binding.
	 *
	 * Resolution order:
	 *   1. Already-resolved singletons / instances.
	 *   2. Singleton definitions (resolved then cached).
	 *   3. Factory bindings (fresh instance each time).
	 *
	 * @param string $abstract Identifier to resolve.
	 * @return mixed
	 *
	 * @throws RuntimeException If the abstract has no registered binding.
	 */
	public function resolve( string $abstract ): mixed {
		// Return cached singleton / pre-built instance.
		if ( isset( $this->resolved[ $abstract ] ) ) {
			return $this->resolved[ $abstract ];
		}

		// Resolve and cache a singleton.
		if ( isset( $this->singletons[ $abstract ] ) ) {
			$this->resolved[ $abstract ] = ( $this->singletons[ $abstract ] )( $this );
			return $this->resolved[ $abstract ];
		}

		// Invoke a factory binding (no cache).
		if ( isset( $this->bindings[ $abstract ] ) ) {
			return ( $this->bindings[ $abstract ] )( $this );
		}

		throw new RuntimeException(
			sprintf( 'No binding registered for "%s" in the service container.', $abstract )
		);
	}

	/**
	 * Public alias for resolve().
	 *
	 * @param string $abstract Identifier.
	 * @return mixed
	 */
	public function make( string $abstract ): mixed {
		return $this->resolve( $abstract );
	}

	/**
	 * Determine whether the container has a binding for the given abstract.
	 *
	 * @param string $abstract Identifier.
	 */
	public function has( string $abstract ): bool {
		return isset( $this->bindings[ $abstract ] )
			|| isset( $this->singletons[ $abstract ] )
			|| isset( $this->resolved[ $abstract ] );
	}

	/**
	 * Remove a binding from the container (useful in tests).
	 *
	 * @param string $abstract Identifier.
	 */
	public function forget( string $abstract ): void {
		unset(
			$this->bindings[ $abstract ],
			$this->singletons[ $abstract ],
			$this->resolved[ $abstract ]
		);
	}
}
