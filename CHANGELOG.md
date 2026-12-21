# Change Log
All notable changes to this project will be documented in this file.
This project adheres to [Semantic Versioning](http://semver.org/).

## Unreleased
### Changed
- The proposed 0.2.0 release requires PHP 8.0 or later. Keep 0.1.x on PHP 7.4.
- Test real calls across namespaces, ignored classes, interfaces and functions, and global fallback with PHPUnit 9.6.

### Fixed
- Resolve namespaces for closures inside named functions on PHP 8.4+ and exclude source paths from closure and anonymous class namespaces. `getCaller()` still returns PHP's original name.

## [0.1.1] - 2016-06-17
### Added
- Added `getCaller()` method to get the name of the class or function of the caller.
- Added example code to the `README.md` file.

### Removed
- Removed superfluous dependency on `brightnucleus\exceptions` and `brightnucleus\config`.

## [0.1.0] - 2016-06-17
### Added
- Initial release to GitHub.

[0.1.1]: https://github.com/brightnucleus/namespace-backtracer/compare/v0.1.0...v0.1.1
[0.1.0]: https://github.com/brightnucleus/namespace-backtracer/compare/v0.0.0...v0.1.0
