# EquityMirror

EquityMirror is a web application designed to facilitate trade mirroring and risk management for users in the financial trading space. The application features a dual-role system, allowing users to operate as either masters or followers, each with distinct functionalities and dashboards.

## Features

- **Secure Authentication**: Users can register and log in securely, ensuring that their data and accounts are protected.
- **Master Dashboard**: Masters can manage trades, configure risk settings, and monitor their followers.
- **Follower Dashboard**: Followers can view trade calls from masters, manage their accounts, and log personal trades.
- **Advanced Risk Management**: The application includes features for setting and enforcing risk parameters for follower accounts.
- **Follower Account Management**: Followers can manage their accounts, including viewing balances and trade history.
- **Comprehensive Logging**: All significant events and actions within the application are logged for audit purposes.

## Installation

1. Clone the repository:
   ```
   git clone https://github.com/pnkodas2025/Quantm.git
   cd EquityMirror
   ```

2. Install dependencies using Composer:
   ```
   composer install
   ```

3. Set up your environment variables:
   - Copy the `.env.example` file to `.env` and update the necessary configurations.

4. Run database migrations:
   ```
   php artisan migrate
   ```

5. Seed the database with initial data:
   ```
   php artisan db:seed
   ```

6. Start the application:
   ```
   php -S localhost:8000 -t public
   ```

## Usage

- Access the application at `http://localhost:8000`.
- Register as a new user or log in with existing credentials.
- Masters can set up their trading strategies and manage followers.
- Followers can view trades and manage their accounts based on the trades mirrored from masters.

## Contributing

Contributions are welcome! Please see the [CONTRIBUTING.md](CONTRIBUTING.md) file for guidelines on how to contribute to this project.

## License

This project is licensed under the MIT License. See the [LICENSE](LICENSE) file for more details.