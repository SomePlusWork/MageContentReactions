# Release Notes

## [1.0.4] - 2026-07-26
### Fixed
- Fixed PHPCS code standards forbidden assert() usage in ReactionRepository
- Fixed template escaping methods in reactions.phtml
- Added ReactionFactory and CollectionFactory for standalone PHPStan compliance
- Added unit test suite and phpunit.xml.dist configuration

## [1.0.3] - 2026-07-26
### Fixed
- Code quality and compatibility improvements

## [1.0.0] - 2024-01-13
### Added
- Initial release of MageContentReactions for Adobe Commerce.
- Built-in support for 6 reaction types (Like, Love, Haha, Wow, Sad, Celebrate).
- Full Page Cache (FPC) compatibility using AJAX data sourcing.
- Comprehensive Admin Configuration panel:
  - Globalization: Toggle the extension on or off.
  - Security: Enable/Disable guest reactions.
  - Customization: Choose which reactions to display.
  - Targeting: Exclude specific CMS pages by identifier.
  - Layout: Option to position the block before or after page content.
- Secure AJAX handling with CSRF validation and form key integration.
- Responsive frontend UI with modern CSS gradients and animations.
- Dark Mode support based on system preferences.
- PSR-4 compliant architecture and optimized database schema.
