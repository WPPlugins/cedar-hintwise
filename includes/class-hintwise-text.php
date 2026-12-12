<?php
/**
 * UTF-8 string helpers that work with or without the mbstring extension.
 *
 * @package Hintwise
 */

defined( 'ABSPATH' ) || exit;

/**
 * Multibyte-safe string functions. mbstring is an optional PHP extension, so
 * every helper checks for it and falls back to PCRE (always available) or
 * byte functions instead of calling mb_* blindly.
 */
class Hintwise_Text {

	/**
	 * Whether mbstring is available. Null = not checked yet.
	 *
	 * @var bool|null
	 */
	private static $mb = null;

	/**
	 * Use mbstring when the extension is loaded.
	 *
	 * @return bool
	 */
	public static function has_mbstring() {
		if ( null === self::$mb ) {
			self::$mb = extension_loaded( 'mbstring' );
		}
		return self::$mb;
	}

	/**
	 * Force the fallback code path (or reset to auto-detect with null). For tests.
	 *
	 * @param bool|null $on True = use mbstring, false = never, null = detect.
	 */
	public static function use_mbstring( $on ) {
		self::$mb = null === $on ? null : ( $on && extension_loaded( 'mbstring' ) );
	}

	/**
	 * Characters in a string.
	 *
	 * @param string $s String.
	 * @return int
	 */
	public static function len( $s ) {
		$s = (string) $s;
		if ( self::has_mbstring() ) {
			return mb_strlen( $s, 'UTF-8' );
		}
		$n = preg_match_all( '/./us', $s );
		return false === $n ? strlen( $s ) : $n;
	}

	/**
	 * Part of a string, counted in characters.
	 *
	 * @param string   $s      String.
	 * @param int      $start  First character (0-based, not negative).
	 * @param int|null $length Max characters, null = to the end.
	 * @return string
	 */
	public static function sub( $s, $start, $length = null ) {
		$s = (string) $s;
		if ( self::has_mbstring() ) {
			return mb_substr( $s, $start, $length, 'UTF-8' );
		}
		if ( ! preg_match_all( '/./us', $s, $m ) ) {
			return (string) substr( $s, $start, $length ?? strlen( $s ) ); // Not valid UTF-8: bytes.
		}
		return implode( '', array_slice( $m[0], $start, $length ) );
	}

	/**
	 * Lowercase a string.
	 *
	 * @param string $s String.
	 * @return string
	 */
	public static function lower( $s ) {
		$s = (string) $s;
		if ( self::has_mbstring() ) {
			return mb_strtolower( $s, 'UTF-8' );
		}
		// ASCII letters only (strtolower() is locale-dependent before PHP 8.2 and could break UTF-8).
		return strtr( $s, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz' );
	}

	/**
	 * Character position of the first match.
	 *
	 * @param string $haystack String to search.
	 * @param string $needle   String to find.
	 * @return int|false
	 */
	public static function pos( $haystack, $needle ) {
		$haystack = (string) $haystack;
		$needle   = (string) $needle;
		if ( '' === $needle ) {
			return false;
		}
		if ( self::has_mbstring() ) {
			return mb_strpos( $haystack, $needle, 0, 'UTF-8' );
		}
		$at = strpos( $haystack, $needle );
		return false === $at ? false : self::len( substr( $haystack, 0, $at ) );
	}
}
