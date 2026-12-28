# Changelog

## [4.2.1](https://github.com/janborg/contao-h4a_gamestats/compare/v4.2.0...v4.2.1) (2026-12-28)


### Bug Fixes

* return empty response if the referenced event does not exist ([#96](https://github.com/janborg/contao-h4a_gamestats/issues/96)) ([47a295a](https://github.com/janborg/contao-h4a_gamestats/commit/47a295afd8173eaf32ae8c821de9515e062ebcff))

## [4.2.0](https://github.com/janborg/contao-h4a_gamestats/compare/v4.1.0...v4.2.0) (2026-08-13)


### Features

* Spieler- und Team-ID der Playerscores erfassen ([311b03d](https://github.com/janborg/contao-h4a_gamestats/commit/311b03d76ca483149d13f8fb20a02c0dfff1ce5c))

## [4.1.0](https://github.com/janborg/contao-h4a_gamestats/compare/v4.0.1...v4.1.0) (2026-08-10)


### Features

* add migrations for content element field switch to handball.net ([#66](https://github.com/janborg/contao-h4a_gamestats/issues/66)) ([b53fad1](https://github.com/janborg/contao-h4a_gamestats/commit/b53fad10d50808add4d2cdeb2d705f4ec8515c87))

## [4.0.1](https://github.com/janborg/contao-h4a_gamestats/compare/v4.0.0...v4.0.1) (2026-08-08)


### Bug Fixes

* add readme ([#65](https://github.com/janborg/contao-h4a_gamestats/issues/65)) ([1217e91](https://github.com/janborg/contao-h4a_gamestats/commit/1217e91711de4a95bc151ae9d097caacae566eb3))
* guard against null team in option callbacks ([#63](https://github.com/janborg/contao-h4a_gamestats/issues/63)) ([b6d2aa6](https://github.com/janborg/contao-h4a_gamestats/commit/b6d2aa65796b9979a6eebe9295fea9b1ee2e9606))

## [4.0.0](https://github.com/janborg/contao-h4a_gamestats/compare/v3.0.5...v4.0.0) (2026-08-08)


### ⚠ BREAKING CHANGES

* Make the bbundle compatible to h4a_tabellen v5 (handball.net) ([#59](https://github.com/janborg/contao-h4a_gamestats/issues/59))

### Features

* Make the bbundle compatible to h4a_tabellen v5 (handball.net) ([#59](https://github.com/janborg/contao-h4a_gamestats/issues/59)) ([5492c5d](https://github.com/janborg/contao-h4a_gamestats/commit/5492c5ddbb4f8bc434dba69bafe60ea1d8d8ac54))
* use handballnet API instead pdf-report parser ([#61](https://github.com/janborg/contao-h4a_gamestats/issues/61)) ([29ed751](https://github.com/janborg/contao-h4a_gamestats/commit/29ed7518e0e88ef00199b00d23e6ab4852acdec7))


### Bug Fixes

* require contao-h4a_tabellen v5 ([#62](https://github.com/janborg/contao-h4a_gamestats/issues/62)) ([74c8e40](https://github.com/janborg/contao-h4a_gamestats/commit/74c8e4041545fce14616504b08aaa2d1d9301182))

## [3.0.5](https://github.com/janborg/contao-h4a_gamestats/compare/v3.0.4...v3.0.5) (2026-07-29)


### Bug Fixes

* remove AbstractController amd ContainerAwareInterface in services.yaml ([#56](https://github.com/janborg/contao-h4a_gamestats/issues/56)) ([05ddaf9](https://github.com/janborg/contao-h4a_gamestats/commit/05ddaf9f51da3e5bb5d81d755c67f9be66447304))


### Miscellaneous Chores

* various cleanups and fixes ([#57](https://github.com/janborg/contao-h4a_gamestats/issues/57)) ([415c790](https://github.com/janborg/contao-h4a_gamestats/commit/415c790c41853011201151fa2d29137ba92823f0))

## [3.0.4](https://github.com/janborg/contao-h4a_gamestats/compare/v3.0.3...v3.0.4) (2026-07-27)


### Miscellaneous Chores

* bump googleapis/release-please-action in the github-actions group ([22ca782](https://github.com/janborg/contao-h4a_gamestats/commit/22ca7823e6e382a0e9a9ad782b93a7daf737b92a))
* improve ci and dependabot ([#52](https://github.com/janborg/contao-h4a_gamestats/issues/52)) ([918069a](https://github.com/janborg/contao-h4a_gamestats/commit/918069a1782aaf86695bc10d53c376a644a44561))

## [3.0.3](https://github.com/janborg/contao-h4a_gamestats/compare/v3.0.2...v3.0.3) (2026-02-28)


### Bug Fixes

* ContainerAwareInterface was removed in Symfony 6 ([b8fb91c](https://github.com/janborg/contao-h4a_gamestats/commit/b8fb91cbfa560bb685ae34b4e78480014de4f66b))

## [3.0.2](https://github.com/janborg/contao-h4a_gamestats/compare/3.0.1...v3.0.2) (2025-12-18)


### Miscellaneous Chores

* update phpstan in dev-dependencies ([#47](https://github.com/janborg/contao-h4a_gamestats/issues/47)) ([a6937bb](https://github.com/janborg/contao-h4a_gamestats/commit/a6937bb5ef5460b5bd0f18019debd39e4eb0fad8))
