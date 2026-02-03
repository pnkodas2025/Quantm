<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Follower Dashboard - EquityMirror</title>
    <link rel="stylesheet" href="/path/to/your/styles.css">
</head>
<body>
    <header>
        <h1>Welcome to Your Follower Dashboard</h1>
        <nav>
            <ul>
                <li><a href="/follower/trades">My Trades</a></li>
                <li><a href="/follower/account">Account Management</a></li>
                <li><a href="/logout">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section>
            <h2>Trade Mirroring Status</h2>
            <p>Your current mirroring status: <strong><?php echo $mirroringStatus; ?></strong></p>
        </section>
        <section>
            <h2>Recent Trade Calls</h2>
            <table>
                <thead>
                    <tr>
                        <th>Trade ID</th>
                        <th>Symbol</th>
                        <th>Quantity</th>
                        <th>Execution Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentTrades as $trade): ?>
                        <tr>
                            <td><?php echo $trade['id']; ?></td>
                            <td><?php echo $trade['symbol']; ?></td>
                            <td><?php echo $trade['quantity']; ?></td>
                            <td><?php echo $trade['execution_time']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
        <section>
            <h2>Risk Management Overview</h2>
            <p>Your current risk profile: <strong><?php echo $riskProfile; ?></strong></p>
        </section>
    </main>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> EquityMirror. All rights reserved.</p>
    </footer>
</body>
</html>