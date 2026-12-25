# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

- `[Unreleased]` for upcoming features.
- `Added` for new features.
- `Changed` for changes in existing functionality.
- `Deprecated` for soon-to-be removed features.
- `Removed` for now removed features.
- `Fixed` for any bug fixes.
- `Security` in case of vulnerabilities

## [3.3.0] - 2026.12.25

### Changed

- Updated to work with Bones `v5.5`

## [3.2.1] - 2026.12.22

### Changed

- Updated the DigitalOcean deploy build command

## [3.2.0] - 2026.12.22

### Added

- Tested up to PHP v8.5
- Added optional Bones `v5.4` values to the app config file
- Added PHPUnit tests, PHPStan analysis and a GitHub Actions workflow
- Added `.gitattributes` file

### Changed

- Updated to work with Bones `v5.4`
- Updated the minimum PHP version to `8.2`, which was already required by Bones
- Updated all dependencies
- `deploy:app` console command ensures the Git target exists before entering maintenance mode
- `deploy:app` console command can be run from any directory
- GitHub Actions workflow ensures `composer.lock` can be installed on each supported PHP version
- Updated documentation

### Fixed

- Fixed `deploy:app` console command continuing, and returning a successful exit code, when a step failed. 
The deployment now stops, and remains in maintenance mode if already entered
- Fixed `deploy:app` console command failing to update the cache when a cached class no longer exists
- Fixed sample greeting being sent when in maintenance mode
- Fixed `composer.lock` containing a dependency which required PHP `8.4`

### Security

- `deploy:app` console command escapes the target argument
- Messages of 5xx exceptions are hidden when not in debug mode (see `app.hide_exception_messages`). 
The maintenance mode message is still returned
- Removed the `X-Application-Version` response header, which exposed the installed Bones version
- `APP_KEY` is encrypted when using the DigitalOcean deploy template

## [3.1.0] - 2024.12.25

### Changed

- Renamed default events
- Updated all dependencies

## [3.0.2] - 2024.12.24

### Added

- Tested up to PHP v8.4

### Changed

- Updated all dependencies

## [3.0.1] - 2024.09.16

### Changed

- Updated all dependencies

## [3.0.0] - 2024.09.04

### Changed

- Updated to work with Bones `v5.0`
- Updated GitHub issue templates
- Updated all dependencies

## [2.1.1] - 2024.04.06

### Changed

- Updated DigitalOcean deploy template

### Removed

- Removed deployment backup paths

## [2.1.0] - 2024.04.03

### Changed

- Updated to work with Bones `v4.2`

## [2.0.0] - 2024.01.08

### Added

- Added app version to app config file
- Added `ConsoleFilters` class

### Changed

- Updated to work with Bones `v4.0`

## [1.0.2] - 2023.08.10

### Changed

- Cleaned up deploy console commands
- Fixed `.gitignore` bugs

## [1.0.1] - 2023.05.06

### Added

- Added missing classmap array in `composer.json`
- Added additional installation instructions

### Changed

- Updated documentation
- Updated the default functionality of the `deploy:app` console command

## [1.0.0] - 2023.04.06

### Added

- Initial release