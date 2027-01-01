<!--
# leaflet module
# Karte auf einer Seite einbinden
#
# Part of »Zugzwang Project«
# https://www.zugzwang.org/modules/leaflet
#
# @author Gustaf Mossakowski <gustaf@koenige.org>
# @copyright Copyright © 2026 Gustaf Mossakowski
# @license http://opensource.org/licenses/lgpl-3.0.html LGPL-3.0
#
# Variables
# audience = programmer
-->

# Karte einbinden

Das Modul bindet interaktive Karten mit [Leaflet](https://leafletjs.com/) und
Mapbox-Kacheln ein. Oft steht die Karte im Seitenfuß und zeigt einen Marker für
Ihren Standort.

## Abhängigkeiten

* `_inc/modules/leaflet` — dieses Modul (Vorlagen, Einstellungen), als
  Git-Submodul eingebunden. Nach dem Klonen im Projektroot `git submodule
  update --init` ausführen (oder mit `--recursive` klonen).
* `www/_behaviour/leaflet` — Leaflet-CSS und -JavaScript unter
  `/_behaviour/leaflet/`. Auf dem Entwicklungsserver über die Wartungsseite
  installieren, Bereich „JavaScript Libraries“.

Welche Versionen von Leaflet, Leaflet.markercluster und Leaflet.fullscreen
kompatibel und getestet sind, steht in `configuration/libraries.cfg`.

Optionale Plugins (Marker-Cluster, Vollbild) benötigen weitere Bibliotheken
unter `www/_behaviour/` und die passenden Einstellungen in
`configuration/settings.cfg` (`leaflet_markercluster`, `leaflet_fullscreen`).

## Mapbox-Einstellungen

Legen Sie in [Mapbox Studio](https://studio.mapbox.com/) ein Zugriffstoken und
einen Kartenstil an. Diese Einstellungen konfigurieren (Website oder Modul):

| Einstellung | Bedeutung |
|-------------|-----------|
| `mapbox_access_token` | Öffentliches Token (`pk.…`) |
| `mapbox_user` | Mapbox-Benutzername |
| `mapbox_style` | Stil-ID für `styles/v1/{user}/{style}` |
| `mapbox_styles` | Liste von Stilen für Karten mit Ebenenauswahl: Titel = Stil-ID |

Die Vorlage `leaflet-tiles-mapbox` erzeugt daraus die Kachelebene.

Für Karten mit mehreren Stilen stattdessen die Vorlage `leaflet-layers-mapbox`
mit `include` einbinden und `mapbox_styles` aus `mf_leaflet_mapbox_styles()` an
die eigene Vorlage übergeben. Sie definiert `baseMaps` für `L.control.layers()`
und `tiles`, den ersten Stil.

## Einstellungen für die Standortkarte

Das Skript `behaviour/location-map.js` (Einbindung mit `%%% script
leaflet/location-map.js %%%`) initialisiert eine Karte mit einem Marker im
Element `#map`. Position und Beschriftungen können in der Website-Konfiguration
gesetzt werden.

## Seitenvorlage

Modulvorlagen und das Standortkarten-Skript in einer Seitenvorlage einbinden
(z. B. `page.template.txt` des Themes).

Im Dokument-`head`, nach `%%% page head %%%`, Leaflet-CSS laden:

	%%% template leaflet-head %%%

An der gewünschten Stelle im HTML einen Karten-Container setzen. Das
Standortkarten-Skript erwartet die Element-`id` `map`:

	<div id="map"></div>

Vor `</body>` bzw. `</html>` Leaflet und das Standortkarten-Skript laden:

	%%% template leaflet-js %%%
	%%% script leaflet/location-map.js %%%

Die Zeile `script` verweist auf `/_behaviour/leaflet/location-map.js`
(Modul-Datei `behaviour/location-map.js`, als zzbrick-Vorlage verarbeitet).

Beispiel (Karte im Fuß auf jeder Seite):

	<footer>
	…
	<div id="map"></div>
	</footer>
	</div>
	%%% template leaflet-js %%%
	%%% script leaflet/location-map.js %%%

Für Karten mit eigenem Verhalten (mehrere Marker, andere Steuerung) ein
eigenes Skript im Theme oder eine andere Modul-Behaviour-Datei statt
`location-map.js` verwenden.

## CSS: Höhe von `#map`

Leaflet misst das **Karten-Element** (`#map`), nicht einen umschließenden
Container. Dem Element braucht eine feste Höhe (oder `height: 100 %` mit einem
Elternelement, das selbst eine Höhe hat). Sonst bleibt die Karte leer oder es
erscheint nur die Hintergrundfarbe eines umgebenden Blocks.

Beispiel:

	footer #map {
		height: 700px;
		margin: 6.25rem auto 0;
	}

Breite, Raster und Abstände an Ihr Theme anpassen.

## Weitere Kartentypen

* **zzform-Tabelle auf der Karte** — Vorlage `leaflet-zzform-map` (GeoJSON,
  optional Marker-Cluster). Siehe `templates/leaflet-zzform-map.template.txt`.
* **Veranstaltungsteilnehmer** — Vorlage `leaflet-participants-map` und
  `mf_leaflet_participants_map()`; Container-`id` ist `participants_map`.

## Checkliste

1. Submodul `leaflet` (Modul) initialisiert, Leaflet-Bibliothek installiert
2. Mapbox-Einstellungen gesetzt
3. Breiten- und Längengrad für die Standortkarte gesetzt
4. `leaflet-head` im Seiten-`head`
5. `<div id="map"></div>` in der Vorlage
6. `leaflet-js` und `leaflet/location-map.js` am Seitenende
7. CSS vergibt `#map` eine sinnvolle Höhe

Nach Änderungen an Vorlagen, Einstellungen oder JavaScript Seite neu laden; bei
gecachtem HTML oder Behaviour ggf. Cache leeren.
