<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 – Access Forbidden</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #ffffff;
            color: #2c3e50;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        .navbar {
            padding: 16px 40px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
        }

        .brand-logo {
            height: 48px;
            object-fit: contain;
        }

        /* Main content */
        .error-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
        }

        .error-card {
            text-align: center;
            max-width: 520px;
            width: 100%;
        }

        /* Lock icon */
        .error-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #fff8ec, #fdf0d5);
            border: 2px solid #c2a25d22;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 32px;
        }

        .error-icon svg {
            width: 46px;
            height: 46px;
            color: #c2a25d;
        }

        /* 403 number */
        .error-code {
            font-size: 80px;
            font-weight: 700;
            color: #c2a25d;
            letter-spacing: -4px;
            line-height: 1;
            margin-bottom: 16px;
        }

        .error-title {
            font-size: 22px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 12px;
        }

        .error-desc {
            font-size: 15px;
            color: #7f8c8d;
            line-height: 1.7;
            margin-bottom: 40px;
        }

        /* Divider */
        .divider {
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #c2a25d, #a88a4d);
            border-radius: 10px;
            margin: 0 auto 40px;
        }

        /* Buttons */
        .btn-group {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.25s ease;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #c2a25d, #a88a4d);
            color: white;
            box-shadow: 0 4px 14px rgba(194, 162, 93, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(194, 162, 93, 0.4);
            color: white;
        }

        .btn-outline {
            background: white;
            color: #555;
            border: 2px solid #e0e0e0;
        }

        .btn-outline:hover {
            border-color: #c2a25d;
            color: #c2a25d;
            transform: translateY(-2px);
        }

        /* Footer note */
        .error-note {
            margin-top: 48px;
            padding-top: 24px;
            border-top: 1px solid #f0f0f0;
            font-size: 13px;
            color: #aaa;
        }

        .error-note span {
            color: #c2a25d;
            font-weight: 500;
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar">
        <a href="{{ url('/') }}">
            <img src="{{ asset('asset/images/logoo.png') }}" alt="Premier Dasco" class="brand-logo">
        </a>
    </nav>

    {{-- Error Content --}}
    <div class="error-wrapper">
        <div class="error-card">

            {{-- Icon --}}
            <div class="error-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 15v2m0 0v2m0-2h2m-2 0H10m2-6V7a4 4 0 00-8 0v4m12 0H6a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2v-6a2 2 0 00-2-2z" />
                </svg>
            </div>

            {{-- Code --}}
            <div class="error-code">403</div>

            {{-- Title --}}
            <h1 class="error-title">Access Restricted</h1>

            <div class="divider"></div>

            {{-- Description --}}
            <p class="error-desc">
                You don't have permission to access this page.<br>
                This area is restricted to administrators only.
            </p>

            {{-- Buttons --}}
            <div class="btn-group">
                <a href="{{ url('/') }}" class="btn btn-primary">
                    ← Back to Home
                </a>
            </div>

            {{-- Footer note --}}
            <div class="error-note">
                If you think this is a mistake, please contact
                <span>your system administrator</span>.
            </div>

        </div>
    </div>

</body>
</html>
