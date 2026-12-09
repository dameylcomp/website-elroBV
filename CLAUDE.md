# Elro BV – WordPress block theme

## Project
Website voor Onderhoudsbedrijf ELRO B.V. (vochtwering, kelderafdichting, schimmelbestrijding).
Ontwerp: design/desktop.png en design/mobile.png. Dit is de bron van waarheid voor de vormgeving.

## Stack
- WordPress in Docker (zie docker-compose.yml), bereikbaar op http://localhost:8080
- Eigen block theme in ./theme (wordt gemount als wp-content/themes/elrobv)
- Geen page builders, geen zware plugins. Alleen core-blokken, theme.json, block patterns en waar nodig eigen CSS.
- WP-CLI: `docker compose run --rm wpcli <commando>`

## Ontwerpregels
- Donker navy (achtergrond), helder blauw als accent in koppen, oranje voor CTA-knoppen en iconen
- Kleuren, fonts en spacing vastleggen in theme.json, niet hardcoden in CSS
- Mobile-first, moet er op mobiel uitzien zoals design/mobile.png
- Alle teksten in het Nederlands
- Iconen als inline SVG (geen icon-font)
- Toegankelijk: voldoende contrast, alt-teksten, focus-states

## Structuur
- Patterns per sectie in theme/patterns/ (hero, diensten-tegels, usp-balk, enz.), zodat de klant ze in de editor kan aanpassen
- Templates in theme/templates/, parts (header/footer) in theme/parts/

## Werkwijze
- Werk in kleine stappen en commit na elke werkende sectie
- Niets aanraken buiten ./theme en ./mu-plugins zonder te vragen
