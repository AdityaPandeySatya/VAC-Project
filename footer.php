<footer id="main-footer" class="premium-footer">
        <div class="container">
            <div class="footer-grid-premium">       
                <div class="footer-brand">
                    <h3 class="footer-logo-premium"><span style="color: var(--royal-blue);">Avansa</span><span style="color: var(--gold);">Digital</span><span style="color: var(--gold);">.</span></h3>
                    <p>Delivering secure, scalable, and high-performance digital solutions for modern businesses.</p>
                    <div class="footer-social-links">
                        <a href="https://wa.me/<?php echo $wa_clean; ?>?text=Hello%20Avansa%20Digital,%20I%20need%20a%20project%20consultation..." target="_blank" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="<?php echo $instagram; ?>" target="_blank" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="<?php echo $linkedin; ?>" target="_blank" title="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="<?php echo $facebook; ?>" target="_blank" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="<?php echo $youtube; ?>" target="_blank" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
                        <a href="<?php echo $github; ?>" target="_blank" title="GitHub"><i class="fa-brands fa-github"></i></a>
                    </div>
                </div>
                
                <div class="footer-links-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="review.php">Client Reviews</a></li>
                        
                        <li><a href="contact.php">Contact Us</a></li>
                        
                        
                    </ul>
                </div>

                <div class="footer-links-col">
                    <h4>Legal</h4>
                    <ul>
                        <li><a href="privacy.php">Privacy Policy</a></li>
                        <li><a href="terms.php">Terms of Service</a></li>
                        <li><a href="refund.php">Refund Policy</a></li>
                    </ul>
                </div>
                
                <div class="footer-contact-col">
                    <h4>Office Details</h4>
                    <p>
                        <i class="fa-solid fa-phone"></i> 
                        <a href="tel:<?php echo str_replace(' ', '', $phone); ?>"><?php echo $phone; ?></a>
                    </p>
                    <p>
                        <i class="fa-solid fa-envelope"></i> 
                        <a href="mailto:<?php echo $email; ?>?subject=New%20Project%20Inquiry"><?php echo $email; ?></a>
                    </p>
                    <p>
                        <i class="fa-solid fa-location-dot"></i> 
                        <a href="https://maps.google.com/?q=Quantum+University,+Roorkee,+Uttarakhand,+India" target="_blank"><?php echo $address; ?></a>
                    </p>
                </div>
            </div>

            <div class="footer-bottom-premium">
                <div class="copyright">
                    <p>©<?php echo date('Y'); ?> Avansa Digital. All Rights Reserved.  
                        <a href="secure-login" style="color: var(--gold); font-weight: 700; margin-left: 10px; text-decoration: none; transition: 0.3s;">Admin 🔒</a> 
                    </p>
                </div>
                <div class="developer-credit">
                    <p>Engineered with <i class="fa-solid fa-bolt" style="color: var(--gold);"></i> & Secure Code by <a href="https://avansa-digital.gt.tc/" target="_blank" style="color: var(--text-h); font-weight: 800; text-decoration: none;">Our Team</a></p>
                </div>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/<?php echo $wa_clean; ?>?text=Hi%20Avansa%20Digital!%20I%20visited%20your%20website%20and%20want%20to%20discuss%20a%20project." class="whatsapp-float-premium" target="_blank" title="Chat with us on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <script src="script.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            
            // ==========================================
            // 1. AOS INITIALIZATION
            // ==========================================
            AOS.init({
                duration: 1000, 
                once: true      
            });

            // ==========================================
            // 2. THEME TOGGLE LOGIC
            // ==========================================
            const toggleBtn = document.getElementById('theme-toggle');
            const themeIcon = document.getElementById('theme-icon');
            const rootElement = document.documentElement;

            function applyTheme(theme) {
                rootElement.setAttribute('data-theme', theme);
                localStorage.setItem('user-theme', theme);
                if (theme === 'dark') {
                    themeIcon.className = 'fa-solid fa-sun'; 
                } else {
                    themeIcon.className = 'fa-solid fa-moon';
                }
            }

            const savedTheme = localStorage.getItem('user-theme');
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

            if (savedTheme) {
                applyTheme(savedTheme);
            } else {
                applyTheme(systemPrefersDark ? 'dark' : 'light');
            }

            if(toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    const currentTheme = rootElement.getAttribute('data-theme');
                    applyTheme((currentTheme === 'dark') ? 'light' : 'dark');
                });
            }

            // ==========================================
            // 3. SCI-FI MAGIC BLUR REVEAL
            // ==========================================
            if('IntersectionObserver' in window) {
                const blurElements = document.querySelectorAll('main h1, main h2, main h3, main p, main .btn, main img, main .feature-box, .service-card, .portfolio-card, .testi-card');
                
                const blurObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('clear-focus');
                        } else {
                            entry.target.classList.remove('clear-focus');
                        }
                    });
                }, { threshold: 0.2, rootMargin: "-10% 0px -10% 0px" });

                blurElements.forEach(el => blurObserver.observe(el));
            }

            // ==========================================
            // 4. SECURE AJAX FORM SUBMISSION
            // ==========================================
            const myForm = document.getElementById('avansa-secure-form');

            if(myForm) {
                myForm.addEventListener('submit', function(e) {
                    e.preventDefault(); 
                    
                    // 🚨 YAHAN BUTTON KI CLASS FIX KI GAYI HAI 👇
                    const btn = this.querySelector('.premium-submit-btn');
                    
                    if (!btn) return; // Error rokne ke liye ek aur check
                    
                    const originalText = btn.innerHTML;
                    
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending Securely...';
                    btn.style.opacity = '0.8';

                    let formData = new FormData(this);

                    fetch('process_form.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.status === 'success') {
                            btn.innerHTML = '<i class="fa-solid fa-check-circle"></i> ' + data.message;
                            btn.style.backgroundColor = '#28a745'; 
                            btn.style.color = '#fff';
                            setTimeout(() => { myForm.reset(); btn.innerHTML = originalText; btn.style.backgroundColor = ''; btn.style.opacity = '1'; }, 3000);
                        } 
                        else if (data.status === 'partial') {
                            btn.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i> ' + data.message;
                            btn.style.backgroundColor = '#ffc107'; 
                            btn.style.color = '#000';
                            setTimeout(() => { myForm.reset(); btn.innerHTML = originalText; btn.style.backgroundColor = ''; btn.style.opacity = '1'; }, 4000);
                        }
                        else {
                            btn.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> ' + data.message;
                            btn.style.backgroundColor = '#dc3545'; 
                            btn.style.color = '#fff';
                            setTimeout(() => { btn.innerHTML = originalText; btn.style.backgroundColor = ''; btn.style.opacity = '1'; }, 4000);
                        }
                    })
                    .catch(error => {
                        btn.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i> Server Error! Try Again';
                        btn.style.backgroundColor = '#dc3545'; 
                        btn.style.color = '#fff';
                        setTimeout(() => { btn.innerHTML = originalText; btn.style.backgroundColor = ''; btn.style.opacity = '1'; }, 4000);
                    });
                });
            }
        });
    </script>

</body>
</html>