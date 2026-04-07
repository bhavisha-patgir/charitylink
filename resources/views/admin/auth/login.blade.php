<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - CharityLink</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --soul-white: #F9F5F0;
            --soul-beige: #F3EDFF;
            --soul-text-deep: #2D2D3A;
            --soul-text-muted: #6B7280;
            --soul-coral: #FF8E7E;
            --soul-peach: #FFF0ED;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #F9F5F0 0%, #FFF0ED 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background Elements */
        body::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255, 142, 126, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            top: -200px;
            right: -200px;
            animation: float 20s ease-in-out infinite;
        }

        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(243, 237, 255, 0.3) 0%, transparent 70%);
            border-radius: 50%;
            bottom: -100px;
            left: -100px;
            animation: float 15s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(30px, -30px) scale(1.1); }
        }

        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 480px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 32px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08), 0 0 1px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.8);
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            background: linear-gradient(135deg, var(--soul-coral) 0%, #FF6B5A 100%);
            padding: 3rem 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .login-header::before {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -100px;
            right: -50px;
        }

        .login-header::after {
            content: '';
            position: absolute;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            bottom: -75px;
            left: -30px;
        }

        .shield-icon {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            position: relative;
            z-index: 1;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .shield-icon i {
            font-size: 2rem;
            color: white;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
        }

        .login-header h3 {
            color: white;
            font-weight: 800;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
            letter-spacing: -0.5px;
        }

        .login-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
            margin: 0;
            position: relative;
            z-index: 1;
            font-weight: 500;
        }

        .login-body {
            padding: 2.5rem;
        }

        .form-label {
            color: var(--soul-text-muted);
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.75rem;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input-icon {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--soul-text-muted);
            z-index: 10;
            font-size: 1.1rem;
        }

        .form-control {
            border: 2px solid var(--soul-beige);
            border-radius: 16px;
            padding: 1rem 1.25rem 1rem 3.5rem;
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--soul-text-deep);
            background: var(--soul-white);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--soul-coral);
            box-shadow: 0 0 0 4px rgba(255, 142, 126, 0.1);
            background: white;
            outline: none;
        }

        .form-control::placeholder {
            color: #B8B8C0;
        }

        .btn-admin-login {
            background: linear-gradient(135deg, var(--soul-coral) 0%, #FF6B5A 100%);
            color: white;
            border: none;
            border-radius: 16px;
            padding: 1rem 2rem;
            font-weight: 700;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(255, 142, 126, 0.25);
            position: relative;
            overflow: hidden;
        }

        .btn-admin-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-admin-login:hover::before {
            left: 100%;
        }

        .btn-admin-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(255, 142, 126, 0.35);
        }

        .btn-admin-login:active {
            transform: translateY(0);
        }

        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }

        .back-link a {
            color: var(--soul-text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-link a:hover {
            color: var(--soul-coral);
            gap: 0.75rem;
        }

        .alert {
            border-radius: 16px;
            border: none;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .alert-danger {
            background: #FEE2E2;
            color: #991B1B;
        }

        .brand-footer {
            text-align: center;
            margin-top: 2rem;
            color: var(--soul-text-muted);
            font-size: 0.85rem;
        }

        .brand-footer span {
            color: var(--soul-coral);
            font-weight: 700;
        }

        @media (max-width: 576px) {
            .login-header {
                padding: 2rem 1.5rem;
            }

            .login-body {
                padding: 2rem 1.5rem;
            }

            .login-header h3 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="shield-icon">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <h3>Guardian Portal</h3>
                <p>Secure Administrative Access</p>
            </div>

            <div class="login-body">
                @if(session('error'))
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label">Email Address</label>
                        <div class="input-group">
                            <i class="fas fa-envelope input-icon"></i>
                            <input 
                                type="email" 
                                name="email" 
                                class="form-control @error('email') is-invalid @enderror" 
                                value="{{ old('email') }}" 
                                placeholder="admin@charitylink.org" 
                                required 
                                autofocus
                            >
                        </div>
                        @error('email')
                            <small class="text-danger fw-600">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <i class="fas fa-lock input-icon"></i>
                            <input 
                                type="password" 
                                name="password" 
                                class="form-control @error('password') is-invalid @enderror" 
                                placeholder="••••••••" 
                                required
                            >
                        </div>
                        @error('password')
                            <small class="text-danger fw-600">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="btn-admin-login">
                        <span>Access Dashboard</span>
                        <i class="fas fa-arrow-right ms-2"></i>
                    </button>

                    <div class="back-link">
                        <a href="{{ url('/') }}">
                            <i class="fas fa-arrow-left"></i>
                            <span>Return to Homepage</span>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="brand-footer">
            Charity<span>Link</span> © 2026 • Empowering Communities
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
