<?php

namespace Pods_Unit_Tests\Pods\Integrations;

use Pods\Integrations\Polylang;
use Pods_Unit_Tests\Pods_UnitTestCase;

/**
 * @group pods
 * @group pods-issue-7673
 */
class PolylangTest extends Pods_UnitTestCase {

	/**
	 * @var mixed
	 */
	protected $polylang = null;

	public function setUp(): void {
		parent::setUp();

		$this->polylang = $GLOBALS['polylang'] ?? null;
	}

	public function tearDown(): void {
		if ( null === $this->polylang ) {
			unset( $GLOBALS['polylang'] );
		} else {
			$GLOBALS['polylang'] = $this->polylang;
		}

		parent::tearDown();
	}

	public function test_get_language_uses_magic_method() {
		// Polylang 3.7 and newer expose the model methods through __call().
		$GLOBALS['polylang'] = (object) [
			'model' => new class() {
				public function __call( $name, $arguments ) {
					if ( 'get_language' === $name ) {
						return (object) [ 'slug' => $arguments[0] ];
					}

					throw new \BadMethodCallException( $name );
				}
			},
		];

		$language = ( new Polylang() )->get_language( 'en' );

		$this->assertIsObject( $language );
		$this->assertSame( 'en', $language->slug );
	}

	public function test_get_language_returns_false_without_model_method() {
		$GLOBALS['polylang'] = (object) [
			'model' => new \stdClass(),
		];

		$this->assertFalse( ( new Polylang() )->get_language( 'en' ) );
	}
}
