# Changelog

All notable changes to `atendwa/filament-theme-abacus` are documented here, in the form of [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

### Fixed

- The small chart in a card of figures stays inside the card.
- Screen readers count the groups of the menu as part of it.

### Changed

- The login page is one card in the middle, without the picture beside it. The error pages keep theirs.
- A heading and its description have a little more room between them.

### Added

- The Abacus theme for Filament 5, in light and dark mode, with its login page, charts and optional error pages.
- Tables made for figures: one strong line under the names of the columns, digits of equal width, and a tint on the rows that add up. On a phone the first column stays in place.
- The fields of a record stand on a card of their own.
- An Appearance page for the accent colour and the fonts of everyone, whose place and access the panel decides.
- In local development, a way to switch between installed themes.
- How the panel works comes with the theme: a menu at the top, full width, filters, forms and records from the side, a View button with an arrow, and "—" in empty cells. `behaviour(false)` leaves it out.
