<?php
/**
 * Inline SVG-iconen voor de patterns.
 *
 * @package elrobv
 */

defined( 'ABSPATH' ) || exit;

/**
 * Geeft een inline SVG-icoon terug. Iconen zijn decoratief (aria-hidden);
 * de betekenis staat altijd in de tekst ernaast.
 *
 * @param string $name  Naam van het icoon.
 * @param string $color orange | blue | light.
 * @return string
 */
function elrobv_icon( $name, $color = 'orange' ) {
	$paths = array(
		'druppel'      => '<path d="M24 6C17 15 12 22.5 12 29a12 12 0 0 0 24 0c0-6.5-5-14-12-23Z"/><path d="M18 30a6 6 0 0 0 5 6"/>',
		'huis'         => '<path d="M5 23 24 7l19 16"/><path d="M10 19v22h10V29h8v12h10V19"/>',
		'schimmel'     => '<circle cx="14" cy="13" r="5"/><circle cx="32" cy="11" r="3.5"/><circle cx="33" cy="29" r="5.5"/><circle cx="15" cy="34" r="4"/><circle cx="23.5" cy="22" r="1.5"/><circle cx="40" cy="18" r="1.2"/><circle cx="24" cy="41" r="1.2"/>',
		'optrekkend'   => '<path d="M16 34V14"/><path d="m10 20 6-6 6 6"/><path d="M30 30V8"/><path d="m24 14 6-6 6 6"/><path d="M5 40c3-2.5 6-2.5 9.5 0s6.5 2.5 9.5 0 6-2.5 9.5 0 6.5 2.5 9.5 0"/>',
		'doorslaand'   => '<path d="M15 6c-2 4-5 7-5 10a5 5 0 0 0 10 0c0-3-3-6-5-10Z"/><path d="M33 6c-2 4-5 7-5 10a5 5 0 0 0 10 0c0-3-3-6-5-10Z"/><path d="M24 24c-2 4-5 7-5 10a5 5 0 0 0 10 0c0-3-3-6-5-10Z"/>',
		'condens'      => '<circle cx="11" cy="10" r="3"/><circle cx="24" cy="8" r="2"/><circle cx="37" cy="10" r="3"/><path d="M17 19c-1 2-2.5 3.5-2.5 5a2.5 2.5 0 0 0 5 0c0-1.5-1.5-3-2.5-5Z"/><path d="M31 19c-1 2-2.5 3.5-2.5 5a2.5 2.5 0 0 0 5 0c0-1.5-1.5-3-2.5-5Z"/><circle cx="24" cy="26" r="2"/><path d="M8 35a4.5 4.5 0 0 0 6.5 4"/><circle cx="24" cy="40" r="2"/><path d="M40 35a4.5 4.5 0 0 1-6.5 4"/>',
		'lauwerkrans'  => '<g><path d="M18 41C10 37 6 28 8 16"/><path d="M11.5 34c-3.5.5-6.5-1-7.5-3.5 3-.5 6 .5 7.5 3.5Z"/><path d="M8.5 27c-3.5-.5-5.5-2.5-5.5-5.5 3 .5 5 2.5 5.5 5.5Z"/><path d="M8.5 20c-2.5-1.5-3.5-4-3-6.5 2.5 1 3.5 3.5 3 6.5Z"/><path d="M15.5 38.5c-1.5 2.5-4.5 3.5-7 3.5 1.5-2.5 4.5-3.5 7-3.5Z"/></g><g transform="matrix(-1 0 0 1 48 0)"><path d="M18 41C10 37 6 28 8 16"/><path d="M11.5 34c-3.5.5-6.5-1-7.5-3.5 3-.5 6 .5 7.5 3.5Z"/><path d="M8.5 27c-3.5-.5-5.5-2.5-5.5-5.5 3 .5 5 2.5 5.5 5.5Z"/><path d="M8.5 20c-2.5-1.5-3.5-4-3-6.5 2.5 1 3.5 3.5 3 6.5Z"/><path d="M15.5 38.5c-1.5 2.5-4.5 3.5-7 3.5 1.5-2.5 4.5-3.5 7-3.5Z"/></g>',
		'diamant'      => '<path d="M14 9h20l8 10-18 21L6 19Z"/><path d="M6 19h36"/><path d="m18 9-4 10 10 21 10-21-4-10"/>',
		'schild'       => '<path d="M24 5 9 10v12c0 10 6.5 17 15 21 8.5-4 15-11 15-21V10Z"/><path d="m17 24 5 5 9-10"/>',
		'telefoon'     => '<path d="M17 6h-6a3 3 0 0 0-3 3c0 17.7 14.3 32 32 32a3 3 0 0 0 3-3v-6l-8-4-4 4c-6-2.5-11.5-8-14-14l4-4Z"/>',
		'mail'         => '<rect x="5" y="10" width="38" height="28" rx="3"/><path d="m6 12 18 14 18-14"/>',
		'locatie'      => '<path d="M24 43s14-12.5 14-23a14 14 0 0 0-28 0c0 10.5 14 23 14 23Z"/><circle cx="24" cy="20" r="5"/>',
		'personen'     => '<circle cx="24" cy="15" r="5"/><path d="M14 38v-3a10 10 0 0 1 20 0v3"/><circle cx="11" cy="18" r="4"/><path d="M4 36v-2a7 7 0 0 1 9-6.7"/><circle cx="37" cy="18" r="4"/><path d="M44 36v-2a7 7 0 0 0-9-6.7"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	$inner = $paths[ $name ];

	return sprintf(
		'<svg class="elro-icon elro-icon--%1$s" viewBox="0 0 48 48" width="48" height="48" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
		esc_attr( $color ),
		$inner
	);
}
