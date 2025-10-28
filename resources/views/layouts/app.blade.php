<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Application de Planification d\'Entraînement')</title>
    
    <!-- Styles Breeze -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Section pour les styles supplémentaires -->
    @stack('styles')
    
    <!-- Votre CSS personnalisé -->
    <style>
        :root {
            --primary-color: #2196F3;
            --secondary-color: #FF9800;
            --light-color: #f5f5f5;
            --dark-color: #333;
            --success-color: #4CAF50;
            --danger-color: #f44336;
            --border-color: #ddd;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f9f9f9;
            color: var(--dark-color);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background-color: var(--primary-color);
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: white;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .auth-links {
            display: flex;
            gap: 15px;
        }
        
        .auth-links a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border: 1px solid white;
            border-radius: 4px;
            transition: all 0.3s;
        }
        
        .auth-links a:hover {
            background-color: white;
            color: var(--primary-color);
        }
        
        .tabs {
            display: flex;
            background-color: white;
            border-radius: 5px;
            overflow: hidden;
            margin: 20px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .tab {
            padding: 12px 20px;
            cursor: pointer;
            background-color: white;
            border: none;
            flex: 1;
            text-align: center;
            transition: background-color 0.3s;
            font-weight: 500;
            text-decoration: none;
            color: var(--dark-color);
        }
        
        .tab:hover {
            background-color: #f0f0f0;
            text-decoration: none;
            color: var(--dark-color);
        }
        
        .tab.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .card {
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .card h3 {
            margin-bottom: 15px;
            color: var(--primary-color);
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 10px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        
        th, td {
            border: 1px solid var(--border-color);
            padding: 8px 12px;
            text-align: center;
        }
        
        th {
            background-color: var(--light-color);
            font-weight: 600;
        }
        
        .month-row {
            background-color: #e3f2fd;
            font-weight: bold;
        }
        
        .week-row {
            background-color: #f5f5f5;
        }
        
        .competition-cell {
            background-color: #fff3e0;
            font-weight: bold;
        }
        
        .period-cell {
            background-color: #e8f5e9;
            font-weight: bold;
        }
        
        .phase-cell {
            background-color: #f3e5f5;
        }
        
        .mesocycle-cell {
            background-color: #e0f2f1;
        }
        
        .training-days-cell {
            background-color: #e8eaf6;
        }
        
        .scrollable-table {
            overflow-x: auto;
            margin-bottom: 20px;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .summary-item {
            background-color: var(--light-color);
            padding: 15px;
            border-radius: 5px;
            text-align: center;
        }
        
        .summary-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
            margin: 10px 0;
        }
        
        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.3s;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #1976D2;
        }
        
        .btn-secondary {
            background-color: var(--secondary-color);
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #F57C00;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .stat-card {
            background-color: white;
            border-radius: 5px;
            padding: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .stat-title {
            font-size: 1rem;
            font-weight: 500;
            margin-bottom: 10px;
            color: var(--dark-color);
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .progress-bar {
            height: 10px;
            background-color: #e0e0e0;
            border-radius: 5px;
            margin-top: 10px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background-color: var(--primary-color);
        }
        
        .legend {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            margin-right: 15px;
        }
        
        .legend-color {
            width: 15px;
            height: 15px;
            margin-right: 5px;
            border-radius: 3px;
        }
        
        @media (max-width: 768px) {
            .tabs {
                flex-direction: column;
            }
            
            .summary-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .scrollable-table {
                font-size: 0.8rem;
            }
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }

        .alert-success {
            color: #3c763d;
            background-color: #dff0d8;
            border-color: #d6e9c6;
        }
        
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <h1>Application de Planification d'Entraînement</h1>
                
                <div class="user-menu">
                    @auth
                        <div class="user-info">
                            <div class="user-avatar">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span>Bonjour, {{ Auth::user()->name }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">
                                Déconnexion
                            </button>
                        </form>
                    @else
                        <div class="auth-links">
                            <a href="{{ route('login') }}">Connexion</a>
                            <a href="{{ route('register') }}">Inscription</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>
    
    <div class="container">
        @auth
            <div class="tabs">
                <a href="{{ route('home') }}" class="tab {{ request()->routeIs('home') ? 'active' : '' }}">Vue d'ensemble</a>
                <a href="{{ route('dashboard') }}" class="tab {{ request()->routeIs('dashboard') ? 'active' : '' }}">Tableau de Bord Nageurs</a>
                <a href="{{ route('training.calendar') }}" class="tab {{ request()->routeIs('training.calendar') ? 'active' : '' }}">Calendrier</a>
                <a href="{{ route('training.plan') }}" class="tab {{ request()->routeIs('training.plan') ? 'active' : '' }}">Plan d'entraînement</a>
                <a href="{{ route('training.stats') }}" class="tab {{ request()->routeIs('training.stats') ? 'active' : '' }}">Statistiques</a>
                <a href="{{ route('training.settings') }}" class="tab {{ request()->routeIs('training.settings') ? 'active' : '' }}">Paramètres</a>
            </div>
        @endauth

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Gestion des boutons d'action
        document.getElementById('exportBtn')?.addEventListener('click', function() {
            alert('Fonctionnalité d\'export à implémenter');
        });

        document.getElementById('printBtn')?.addEventListener('click', function() {
            window.print();
        });

        document.getElementById('resetBtn')?.addEventListener('click', function() {
            if (confirm('Êtes-vous sûr de vouloir réinitialiser toutes les données?')) {
                fetch('{{ route("training.reset") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                }).then(response => {
                    if (response.ok) {
                        location.reload();
                    }
                });
            }
        });

        document.getElementById('importBtn')?.addEventListener('click', function() {
            alert('Fonctionnalité d\'import à implémenter');
        });
    </script>
    @stack('scripts')
</body>
</html>