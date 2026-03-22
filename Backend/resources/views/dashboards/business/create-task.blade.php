<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Task — {{ config('app.name', 'SENETEL') }}</title>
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
        .logout-btn {
            padding: 8px 16px;
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.25);
            border-radius: 8px;
            color: #ef4444;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .content {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 24px;
        }
        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 8px;
        }
        .page-subtitle {
            font-size: 15px;
            color: var(--muted);
            margin-bottom: 40px;
        }
        .form-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
        }
        .form-section {
            margin-bottom: 32px;
        }
        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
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
        input, select, textarea {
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
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        input:focus, select:focus, textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,108,255,0.12);
        }
        .form-hint {
            font-size: 12px;
            color: var(--muted);
            margin-top: 6px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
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
        .alert {
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            border: 1px solid rgba(239,68,68,0.3);
            background: rgba(239,68,68,0.1);
            color: #ef4444;
        }
        .budget-info {
            background: rgba(79,108,255,0.05);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
            margin-top: 16px;
        }
        .budget-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .budget-label { color: var(--muted); }
        .budget-value { font-weight: 700; color: var(--text); }
        @media (max-width: 768px) {
            .form-row { grid-template-columns: 1fr; }
            .page-title { font-size: 24px; }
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
        <h1 class="page-title">Post a New Task</h1>
        <p class="page-subtitle">Create tasks to reach thousands of earners in our network</p>

        @if($errors->any())
            <div class="alert">
                <strong>Error:</strong> {{ $errors->first() }}
            </div>
        @endif

        <div class="form-card">
            <form method="POST" action="{{ route('business.storeTask') }}">
                @csrf

                <!-- Basic Information -->
                <div class="form-section">
                    <h2 class="section-title">Task Details</h2>

                    <div class="form-group">
                        <label for="title">Task Title</label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="e.g., Download and Install MyApp"
                            required
                        />
                        <div class="form-hint">A clear, descriptive title for your task</div>
                    </div>

                    <div class="form-group">
                        <label for="description">Task Description</label>
                        <textarea 
                            id="description" 
                            name="description"
                            placeholder="Describe what users need to do..."
                            required
                        >{{ old('description') }}</textarea>
                        <div class="form-hint">Include any specific instructions or requirements</div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="type">Task Type</label>
                            <select id="type" name="type" required>
                                <option value="">-- Select Type --</option>
                                <option value="app_download" {{ old('type') === 'app_download' ? 'selected' : '' }}>App Download</option>
                                <option value="website_visit" {{ old('type') === 'website_visit' ? 'selected' : '' }}>Website Visit</option>
                                <option value="survey" {{ old('type') === 'survey' ? 'selected' : '' }}>Survey</option>
                                <option value="registration" {{ old('type') === 'registration' ? 'selected' : '' }}>User Registration</option>
                                <option value="custom" {{ old('type') === 'custom' ? 'selected' : '' }}>Custom Task</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="category">Category</label>
                            <input 
                                type="text" 
                                id="category" 
                                name="category"
                                value="{{ old('category') }}"
                                placeholder="e.g., Mobile Apps, E-commerce"
                            />
                        </div>
                    </div>
                </div>

                <!-- Links & URLs -->
                <div class="form-section">
                    <h2 class="section-title">App or Website Details</h2>

                    <div class="form-group">
                        <label for="app_url">App URL (Optional)</label>
                        <input 
                            type="url" 
                            id="app_url" 
                            name="app_url"
                            value="{{ old('app_url') }}"
                            placeholder="https://play.google.com/store/apps/..."
                        />
                        <div class="form-hint">Link to your app on Google Play or App Store</div>
                    </div>

                    <div class="form-group">
                        <label for="website_url">Website URL (Optional)</label>
                        <input 
                            type="url" 
                            id="website_url" 
                            name="website_url"
                            value="{{ old('website_url') }}"
                            placeholder="https://yourwebsite.com"
                        />
                        <div class="form-hint">Link to your website</div>
                    </div>

                    <div class="form-group">
                        <label for="requirements">Requirements (Optional)</label>
                        <textarea 
                            id="requirements" 
                            name="requirements"
                            placeholder="Specific requirements users must meet (e.g., minimum age, location, etc.)"
                        >{{ old('requirements') }}</textarea>
                    </div>
                </div>

                <!-- Budget & Users -->
                <div class="form-section">
                    <h2 class="section-title">Budget & Target</h2>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="amount_per_user">Amount Per User ($)</label>
                            <input 
                                type="number" 
                                id="amount_per_user" 
                                name="amount_per_user"
                                value="{{ old('amount_per_user') }}"
                                min="0.10"
                                max="1000"
                                step="0.01"
                                placeholder="0.50"
                                required
                                onchange="calculateBudget()"
                            />
                            <div class="form-hint">How much you'll pay per completed task</div>
                        </div>

                        <div class="form-group">
                            <label for="target_users">Number of Users Needed</label>
                            <input 
                                type="number" 
                                id="target_users" 
                                name="target_users"
                                value="{{ old('target_users') }}"
                                min="1"
                                max="100000"
                                placeholder="100"
                                required
                                onchange="calculateBudget()"
                            />
                            <div class="form-hint">How many users need to complete this task</div>
                        </div>
                    </div>

                    <!-- Budget Calculation -->
                    <div class="budget-info">
                        <div class="budget-row">
                            <span class="budget-label">Total Budget Required:</span>
                            <span class="budget-value" id="total-budget">$0.00</span>
                        </div>
                        <div class="budget-row">
                            <span class="budget-label">Your Available Balance:</span>
                            <span class="budget-value">${{ number_format($wallet->balance, 2) }}</span>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Create & Post Task</button>
            </form>
        </div>
    </div>

    <script>
        function calculateBudget() {
            const amountPerUser = parseFloat(document.getElementById('amount_per_user').value) || 0;
            const targetUsers = parseInt(document.getElementById('target_users').value) || 0;
            const totalBudget = amountPerUser * targetUsers;
            document.getElementById('total-budget').textContent = '$' + totalBudget.toFixed(2);
        }
        // Calculate on page load
        calculateBudget();
    </script>

</body>
</html>
