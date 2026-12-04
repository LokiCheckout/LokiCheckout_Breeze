# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.6] - 03 December 2026
### Changed
- Clarified that Breeze themes need only `LokiCheckout_Luma`; installing `LokiCheckout_Breeze` is optional.
- Declared the Composer development dependencies needed to run the module’s tests.

### Fixed
- Removed PHP 8.1 from the module’s compatibility metadata. The Composer minimum was already PHP 8.2.

## [1.0.5] - 06 November 2026
### Removed
- Remove PHP 8.1 support, add PHP 8.5 support

## [1.0.4] - 28 August 2025
### Fixed
- Add CI files
- Replace yireo/opensearch with yireo/opensearch-dummy in Gitlab CI

## [1.0.3] - 26 August 2025
### Fixed
- edc8117 Add GitLab CI files

## [1.0.2] - 21 August 2025
### Fixed
- Lower requirements to PHP 8.1

## [1.0.1] - 07 August 2025
### Fixed
- Lower PHP requirement to PHP 8.2+

## [1.0.0] - 22 July 2025
- Rename PHP namespace from `Yireo_Loki*` to `Loki*`
- Rename composer package from `yireo/magento2-loki*` to `loki/magento2*`
