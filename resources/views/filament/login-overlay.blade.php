@if(request()->routeIs('filament.admin.auth.login'))
    <script>
        (function () {
            // Check if logo was already clicked
            if (localStorage.getItem('ministryLogoClicked') === 'true') {
                return; // Don't show overlay if already clicked
            }

            // Wait for DOM to be ready
            function initOverlay() {
                // Remove any existing overlays first
                const existingOverlays = document.querySelectorAll('#loginLogoOverlay');
                existingOverlays.forEach(el => el.remove());

                // Create overlay element
                const overlay = document.createElement('div');
                overlay.id = 'loginLogoOverlay';
                overlay.style.cssText = 'position: fixed !important; top: 0 !important; left: 0 !important; width: 100% !important; height: 100% !important; background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #2563eb 100%) !important; display: flex !important; align-items: center !important; justify-content: center !important; z-index: 999999 !important; transition: opacity 0.5s ease-out !important;';

                overlay.innerHTML = `
                    <div style="text-align: center;">
                        <a href="/login" id="overlayLogoLink" style="display: inline-block; cursor: pointer; transition: transform 0.2s ease;">
                            <img 
                                src="{{ asset('images/mio-removebg-preview.png') }}" 
                                alt="Ministry Logo" 
                                id="overlayLogo"
                                style="max-width: 300px; width: auto; height: auto; animation: pulseOverlay 2s ease-in-out infinite; filter: drop-shadow(0 10px 30px rgba(0, 0, 0, 0.3));"
                            />
                        </a>
                        <div style="color: white; margin-top: 2rem; font-size: 1.25rem; font-weight: 600; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); font-family: 'Cairo', 'Segoe UI', sans-serif;">
                            Interior Ministry Vehicle System
                        </div>
                        <div style="color: rgba(255, 255, 255, 0.95); margin-top: 0.75rem; font-size: 1.1rem; font-weight: 600; text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.5); font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; letter-spacing: 0.3px; direction: rtl; text-align: center;">
                            انقر على الشعار للمتابعة (Public Login)
                        </div>
                    </div>
                `;

                // Add to body
                document.body.appendChild(overlay);

                // Add CSS for animation
                if (!document.getElementById('overlayPulseStyle')) {
                    const style = document.createElement('style');
                    style.id = 'overlayPulseStyle';
                    style.textContent = `
                        @keyframes pulseOverlay {
                            0%, 100% { transform: scale(1); opacity: 1; }
                            50% { transform: scale(1.05); opacity: 0.9; }
                        }
                        #overlayLogoLink:hover #overlayLogo {
                            animation-duration: 1.2s !important;
                            filter: drop-shadow(0 15px 40px rgba(0, 0, 0, 0.4)) !important;
                        }
                    `;
                    document.head.appendChild(style);
                }

                // Find login form elements
                const loginForm = document.querySelector('.fi-simple-main');
                const loginContainer = document.querySelector('.fi-simple-layout');
                const loginMainCtn = document.querySelector('.fi-simple-main-ctn');

                // Hide login form initially
                if (loginForm) {
                    loginForm.style.cssText += 'opacity: 0 !important; pointer-events: none !important; visibility: hidden !important;';
                }

                if (loginContainer) {
                    loginContainer.style.cssText += 'pointer-events: none !important;';
                }

                if (loginMainCtn) {
                    loginMainCtn.style.cssText += 'pointer-events: none !important;';
                }

                // Get logo link
                const logoLink = document.getElementById('overlayLogoLink');
                if (!logoLink) return;

                // Hide Filament brand logo on login page
                const brandLogo = document.querySelector('.fi-simple-layout .fi-logo');
                const brandSlot = document.querySelector('.fi-simple-layout [data-slot="brand"]');

                if (brandLogo) {
                    brandLogo.style.cssText += 'display: none !important; visibility: hidden !important;';
                }

                if (brandSlot) {
                    brandSlot.style.cssText += 'display: none !important; visibility: hidden !important;';
                }

                // Hide any logo pseudo-elements
                const style = document.createElement('style');
                style.id = 'hideLoginLogo';
                style.textContent = `
                    .fi-simple-layout .fi-logo,
                    .fi-simple-layout .fi-logo::before,
                    .fi-simple-layout .fi-logo::after,
                    .fi-simple-layout [data-slot="brand"],
                    .fi-simple-layout [data-slot="brand"]::before,
                    .fi-simple-layout [data-slot="brand"]::after {
                        display: none !important;
                        visibility: hidden !important;
                        opacity: 0 !important;
                        content: none !important;
                    }
                `;
                document.head.appendChild(style);

                // Handle logo click
                function removeOverlay() {
                    // Mark as clicked
                    localStorage.setItem('ministryLogoClicked', 'true');

                    // Fade out overlay
                    overlay.style.opacity = '0';
                    overlay.style.transition = 'opacity 0.4s ease-out';

                    // Ensure brand logo stays hidden
                    if (brandLogo) {
                        brandLogo.style.cssText += 'display: none !important; visibility: hidden !important; opacity: 0 !important;';
                    }

                    if (brandSlot) {
                        brandSlot.style.cssText += 'display: none !important; visibility: hidden !important; opacity: 0 !important;';
                    }

                    // Show login form
                    setTimeout(function () {
                        if (loginForm) {
                            loginForm.style.cssText += 'opacity: 1 !important; pointer-events: auto !important; visibility: visible !important;';
                        }

                        if (loginContainer) {
                            loginContainer.style.cssText += 'pointer-events: auto !important;';
                        }

                        if (loginMainCtn) {
                            loginMainCtn.style.cssText += 'pointer-events: auto !important;';
                        }

                        // Completely remove overlay
                        overlay.style.display = 'none';
                        if (overlay.parentNode) {
                            overlay.remove();
                        }
                    }, 400);
                }

            logoLink.addEventListener('click', function(e) {
                // e.preventDefault(); 
                // e.stopPropagation();
                
                // Mark as clicked
                localStorage.setItem('ministryLogoClicked', 'true');
                
                // Allow default navigation to href="{{ route('login') }}"
            });

                // Hover effects
                logoLink.addEventListener('mouseenter', function () {
                    this.style.transform = 'scale(1.02)';
                });

                logoLink.addEventListener('mouseleave', function () {
                    this.style.transform = 'scale(1)';
                });
            }

            // Initialize when DOM is ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initOverlay);
            } else {
                initOverlay();
            }

            // Also try after a short delay to catch Livewire updates
            setTimeout(initOverlay, 100);
        })();
    </script>
@endif