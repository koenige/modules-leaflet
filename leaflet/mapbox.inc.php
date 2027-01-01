<?php 

/**
 * leaflet module
 * Mapbox styles
 *
 * Part of »Zugzwang Project«
 * https://www.zugzwang.org/modules/leaflet
 *
 * @author Gustaf Mossakowski <gustaf@koenige.org>
 * @copyright Copyright © 2026 Gustaf Mossakowski
 * @license http://opensource.org/licenses/lgpl-3.0.html LGPL-3.0
 */


/**
 * get mapbox styles as title/style pairs for use in template leaflet-layers-mapbox
 *
 * @return array indexed list of ['title' => …, 'style' => …]
 */
function mf_leaflet_mapbox_styles() {
	$styles = wrap_setting('mapbox_styles');
	if (!$styles) return [];
	$list = [];
	foreach ($styles as $title => $style)
		$list[] = ['title' => $title, 'style' => $style];
	return $list;
}
