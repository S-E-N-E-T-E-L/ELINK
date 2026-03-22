<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Business Wallet — {{ config('app.name', 'SENETEL') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;0,9..144,700;0,9..144,900;1,9..144,700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #04060f; --surface: #0b0f1e; --card: #0f1425;
            --border: rgba(99,120,255,0.12); --accent: #4f6cff;
            --accent-g: linear-gradient(135deg, #4f6cff 0%, #a36eff 100%);
            --text: #e8ecff; --muted: #7880a8;
        }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(20px);
            background: rgba(4,6,15,0.75);
            border-bottom: 1px solid var(--border);
        }
        .nav-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 68px;
        }
        .logo { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .logo-mark {
            width: 38px; height: 38px;
            background: var(--accent-g);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Syne', sans-serif;
            font-weight: 800; font-size: 18px; color: #fff;
            box-shadow: 0 0 20px rgba(79,108,255,0.4);
        }
        .logo-text {
            font-family: 'Syne', sans-serif;
            font-weight: 700; font-size: 20px; color: var(--text);
        }
        .nav-right { display: flex; align-items: center; gap: 16px; }
        .nav-link {
            padding: 8px 16px;
            background: rgba(79,108,255,0.05);
            border: 1px solid var(--border);
            color: var(--text);
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .nav-link:hover {
            background: rgba(79,108,255,0.15);
            border-color: var(--accent);
        }
        .logout-btn {
            padding: 8px 16px;
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.25);
            border-radius: 8px;
            color: #ef4444;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .content {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 24px;
        }
        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 32px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 8px;
        }
        .page-subtitle {
            font-size: 15px;
            color: var(--muted);
            margin-bottom: 40px;
        }
        .wallet-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
            margin-bottom: 40px;
        }
        .wallet-balance {
            text-align: center;
            margin-bottom: 32px;
        }
        .balance-label {
            font-size: 14px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 12px;
        }
        .balance-value {
            font-family: 'Syne', sans-serif;
            font-size: 48px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 8px;
        }
        .balance-meta {
            font-size: 13px;
            color: var(--muted);
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 8px;
        }
        input, select {
            width: 100%;
            padding: 13px 16px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s;
        }
        input:focus, select:focus {
            border-color: var(--accent);
        }
        .btn-submit {
            width: 100%;
            padding: 15px;
            background: var(--accent-g);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-family: 'Syne', sans-serif;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 0 20px rgba(79,108,255,0.3);
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(79,108,255,0.4);
        }
        .wallet-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }
        .info-box {
            background: rgba(79,108,255,0.05);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
        }
        .info-label {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 8px;
        }
        .info-value {
            font-family: 'Syne', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--text);
        }
        .alert {
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .alert-success {
            background: rgba(16,185,129,0.1);
            border: 1px solid rgba(16,185,129,0.3);
            color: #10b981;
        }
        .alert-error {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.3);
            color: #ef4444;
        }
    </style>
</head>
<body>

    <nav>
        <div class="nav-inner">
            <a href="/" class="logo">
                <div class="logo-mark">S</div>
                <span class="logo-text">SENETEL</span>
            </a>
            <div class="nav-right">
                <a href="{{ route('business.dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('business.wallet') }}" class="nav-link">Wallet</a>
                <a href="{{ route('business.tasks') }}" class="nav-link">My Tasks</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="content">
        <h1 class="page-title">Your Wallet</h1>
        <p class="page-subtitle">Manage your funds and payment methods</p>

        @if(session('success'))
            <div class="alert alert-success">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Wallet Balance -->
        <div class="wallet-card">
            <div class="wallet-balance">
                <div class="balance-label">Current Balance</div>
                <div class="balance-value">${{ number_format($wallet->balance, 2) }}</div>
                <div class="balance-meta">Ready to fund your tasks</div>
            </div>

            <!-- Wallet Info -->
            <div class="wallet-info">
                <div class="info-box">
                    <div class="info-label">Total Funded</div>
                    <div class="info-value">${{ number_format($wallet->total_funded, 2) }}</div>
                </div>
                <div class="info-box">
                    <div class="info-label">Total Spent</div>
                    <div class="info-value">${{ number_format($wallet->total_spent, 2) }}</div>
                </div>
                @if($wallet->payment_method)
                <div class="info-box">
                    <div class="info-label">Payment Method</div>
                    <div class="info-value" style="text-transform: capitalize;">{{ $wallet->payment_method }}</div>
                </div>
                @endif
            </div>

            <!-- Add Funds Form -->
            <form method="POST" action="{{ route('business.addFunds') }}">
                @csrf
                <h2 style="font-family: 'Syne', sans-serif; font-size: 20px; margin-bottom: 20px; color: var(--text);">Add Funds</h2>

                <div class="form-group">
                    <label for="amount">Amount (USD)</label>
                    <input 
                        type="number" 
                        id="amount" 
                        name="amount"
                        min="10"
                        max="50000"
                        step="0.01"
                        placeholder="e.g., 100.00"
                        required
                    />
                </div>

                <div class="form-group">
                    <label for="payment_method">Payment Method</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="">-- Select Payment Method --</option>
                        <option value="stripe">Stripe Card</option>
                        <option value="paypal">PayPal</option>
                        <option value="bank_transfer">Bank Transfer</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="payment_account">Payment Account / Email</label>
                    <input 
                        type="text" 
                        id="payment_account" 
                        name="payment_account"
                        placeholder="e.g., your@email.com or account number"
                        required
                    />
                </div>

                <button type="submit" class="btn-submit">Add Funds Now</button>
            </form>
        </div>

    </div>

</body>
</html>
