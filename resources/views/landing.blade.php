<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Interior Ministry Vehicle System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #2563eb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .landing-container {
            text-align: center;
            z-index: 10;
            position: relative;
        }

        /* Ministry Logo Pulse Animation */
        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.05);
                opacity: 0.9;
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
                transform: scale(1);
            }

            to {
                opacity: 0;
                transform: scale(0.9);
            }
        }

        .ministry-logo-link {
            display: inline-block;
            text-decoration: none;
            transition: transform 0.2s ease;
            cursor: pointer;
        }

        .ministry-logo-link:hover {
            transform: scale(1.02);
        }

        .ministry-logo {
            display: block;
            max-width: 300px;
            width: auto;
            height: auto;
            animation: pulse 2s ease-in-out infinite;
            transition: animation-duration 0.3s ease;
            filter: drop-shadow(0 10px 30px rgba(0, 0, 0, 0.3));
        }

        .ministry-logo-link:hover .ministry-logo {
            animation-duration: 1.2s;
            filter: drop-shadow(0 15px 40px rgba(0, 0, 0, 0.4));
        }

        .landing-container.fade-out {
            animation: fadeOut 0.5s ease-out forwards;
        }

        .welcome-text {
            color: white;
            margin-top: 2rem;
            font-size: 1.25rem;
            font-weight: 600;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            opacity: 0.95;
        }

        .click-hint {
            color: rgba(255, 255, 255, 0.95);
            margin-top: 0.75rem;
            font-size: 1.1rem;
            font-weight: 600;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.5);
            letter-spacing: 0.3px;
            direction: rtl;
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #2563eb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s ease-out, visibility 0.5s ease-out;
        }

        .loading-overlay.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
    </style>
</head>

<body>
    <div class="landing-container" id="landingContainer">
        <div class="ministry-logo-link" id="logoLink" title="Click to login">
            <img src="{{ asset('images/mio-removebg-preview.png') }}" alt="Ministry Logo" class="ministry-logo"
                id="ministryLogo" />
        </div>
        <div class="welcome-text">Interior Ministry Vehicle System</div>
        <div class="click-hint">انقر على الشعار للمتابعة</div>
    </div>

    <script>
        (function () {
            const logoLink = document.getElementById('logoLink');
            const landingContainer = document.getElementById('landingContainer');
            const loginUrl = '/login';

            // Handle logo click
            logoLink.addEventListener('click', function (e) {
                e.preventDefault();

                // Add fade-out animation
                landingContainer.classList.add('fade-out');

                // Navigate to login after animation
                setTimeout(function () {
                    window.location.href = loginUrl;
                }, 500);
            });

            // Add click effect
            logoLink.addEventListener('mousedown', function () {
                this.style.transform = 'scale(0.98)';
            });

            logoLink.addEventListener('mouseup', function () {
                this.style.transform = 'scale(1.02)';
            });
        })();
    </script>
</body>

</html>