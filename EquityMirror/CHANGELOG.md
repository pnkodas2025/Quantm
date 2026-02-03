# CHANGELOG for EquityMirror

## [Unreleased]
- Initial project setup with basic structure.

## [0.1.0] - 2023-10-01
### Added
- Created the main project structure including directories for controllers, models, services, middlewares, and views.
- Implemented user authentication with login and registration functionalities in `AuthController.php`.
- Developed master and follower dashboards in `DashboardController.php`.
- Added trade management features for master users in `MasterController.php`.
- Implemented follower functionalities in `FollowerController.php`.
- Created API endpoints for trade mirroring in `Api/MirrorController.php`.
- Defined user and account models in `User.php` and `Account.php`.
- Established trade model in `Trade.php` and mirroring rules in `MirrorRule.php`.
- Created risk profile management in `RiskProfile.php`.
- Developed services for authentication, mirroring, risk management, and logging.
- Set up middleware for route protection in `AuthMiddleware.php`.
- Created initial views for master and follower dashboards, and authentication pages.
- Configured application settings in `config/app.php`, `config/database.php`, `config/logging.php`, and `config/mirror.php`.
- Added database migration for users table and seeder for initial user data.
- Implemented logging functionality for significant events.
- Created deployment scripts and Docker configuration for containerized deployment.
- Added testing framework with feature and unit tests for authentication and risk management.

## [0.1.1] - 2023-10-15
### Changed
- Updated logging configurations to include more detailed output formats.
- Improved user experience on dashboards with enhanced data presentation.

## [0.1.2] - 2023-10-30
### Fixed
- Resolved issues with session management in `AuthService.php`.
- Fixed bugs in the trade mirroring process to ensure accurate trade execution for followers.

## [0.1.3] - 2023-11-15
### Added
- Introduced comprehensive logging for all major actions within the application.
- Enhanced risk management features to allow for more granular control over follower accounts.

## [0.1.4] - 2023-11-30
### Changed
- Refined user interface for authentication pages to improve accessibility.
- Optimized database queries for better performance in dashboard data retrieval.

## [0.1.5] - 2023-12-15
### Fixed
- Addressed security vulnerabilities in authentication processes.
- Fixed minor bugs reported by users in the dashboard functionalities.

## [0.1.6] - 2024-01-01
### Added
- Implemented user account management features for followers.
- Added onboarding email template for new users.