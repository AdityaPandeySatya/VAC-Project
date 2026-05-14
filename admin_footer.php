</div> <div id="logout-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100vh; background: rgba(0, 0, 0, 0.6); z-index: 9999; justify-content: center; align-items: center; backdrop-filter: blur(5px);">
        <div id="popup-box" style="background: #fff; padding: 40px; border-radius: 15px; width: 90%; max-width: 400px; text-align: center; box-shadow: 0 20px 50px rgba(0,0,0,0.2); transform: scale(0.9); transition: 0.3s;">
            <div style="font-size: 50px; color: #dc3545; margin-bottom: 15px;"><i class="fa-solid fa-circle-exclamation"></i></div>
            <h3 style="margin-top: 0; color: #1a1a2e; font-size: 24px;">Ready to Leave?</h3>
            <p style="color: #666; font-size: 15px; margin-bottom: 30px;">Are you sure you want to end your secure session and log out?</p>
            
            <div style="display: flex; gap: 15px; justify-content: center;">
                <button onclick="hideLogoutPopup()" style="padding: 12px 25px; border: 1px solid #ccc; background: #f8f9fa; border-radius: 8px; font-weight: bold; cursor: pointer; color: #333; transition: 0.3s;">Cancel</button>
                <a href="logout.php" style="padding: 12px 25px; background: #dc3545; border-radius: 8px; font-weight: bold; cursor: pointer; color: white; text-decoration: none; transition: 0.3s; box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);">Yes, Log Out</a>
            </div>
        </div>
    </div>

    <script>
        // --- 1. CRM AJAX LOGIC ---
        async function updateLead(id, action) {
    const tokenTag = document.querySelector('meta[name="csrf-token"]');
    
    // Check agar token mil raha hai
    if (!tokenTag) {
        alert("Security Error: CSRF Token missing in header!");
        return;
    }

    const csrfToken = tokenTag.getAttribute('content');

    try {
        const res = await fetch('update_lead.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken 
            },
            body: JSON.stringify({ id: id, action: action })
        });

        // Check agar server ne sahi response diya
        const text = await res.text();
        try {
            const result = JSON.parse(text);
            if (result.success) {
                location.reload(); 
            } else {
                alert("❌ Error: " + result.message);
            }
        } catch (jsonErr) {
            console.error("Server Response:", text);
            alert("Server Error: PHP file is outputting invalid data.");
        }
    } catch (e) {
        alert("Network Error: Check your internet or if update_lead.php exists!");
    }
}

        // --- 2. MOBILE SIDEBAR TOGGLE ---
        function toggleSidebar() { document.querySelector('.sidebar').classList.toggle('active'); }

        // --- 3. AUTO LOGOUT TIMER ---
        let timeLeft = <?php echo isset($remaining_time) ? $remaining_time : 900; ?>; 
        const timerDisplay = document.getElementById('time-left');
        const timerBox = document.getElementById('session-timer');

        function formatTime(seconds) {
            const m = Math.floor(seconds / 60).toString().padStart(2, '0');
            const s = (seconds % 60).toString().padStart(2, '0');
            return `${m}:${s}`;
        }

        timerDisplay.textContent = formatTime(timeLeft);
        const countdown = setInterval(() => {
            timeLeft--;
            timerDisplay.textContent = formatTime(timeLeft);
            if(timeLeft <= 60) {
                timerBox.style.background = '#f8d7da';
                timerBox.style.color = '#721c24';
                timerBox.style.border = '1px solid #f5c6cb';
            }
            if (timeLeft <= 0) {
                clearInterval(countdown);
                window.location.href = 'logout.php'; 
            }
        }, 1000);

        // --- 4. LOGOUT POPUP ---
        function showLogoutPopup() {
            document.getElementById('logout-modal').style.display = 'flex';
            setTimeout(() => { document.getElementById('popup-box').style.transform = 'scale(1)'; }, 10);
        }
        function hideLogoutPopup() {
            document.getElementById('popup-box').style.transform = 'scale(0.9)';
            setTimeout(() => { document.getElementById('logout-modal').style.display = 'none'; }, 200);
        }

        // --- 5. BFCACHE FIX ---
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) window.location.reload();
        });

        // --- 6. ADD PROJECT ---
        async function addProject() {
            const title = document.getElementById('p_title').value;
            const tag = document.getElementById('p_tag').value;
            const desc = document.getElementById('p_desc').value;
            const link = document.getElementById('p_link').value;
            const imageFile = document.getElementById('p_image').files[0];

            if(!title || !desc || !imageFile) { alert("Required fields missing!"); return; }

            let formData = new FormData();
            formData.append('action', 'add');
            formData.append('title', title);
            formData.append('tag', tag);
            formData.append('desc', desc);
            formData.append('link', link);
            formData.append('image', imageFile);

            try {
                const res = await fetch('manage_portfolio.php', { method: 'POST', body: formData });
                const result = await res.json();
                if(result.success) { alert(result.message); location.reload(); } 
                else alert(result.message);
            } catch(e) { console.error(e); alert("Network Error!"); }
        }

        // --- 7. DELETE PROJECT ---
        async function deleteProject(id) {
            if(!confirm("Delete this project permanently?")) return;
            try {
                const res = await fetch('manage_portfolio.php', {
                    method: 'POST', headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({action: 'delete', id: id})
                });
                const result = await res.json();
                if(result.success) location.reload(); else alert(result.message);
            } catch(e) { console.error(e); }
        }

        // --- 8. SERVICES (ADD/DELETE) ---
        async function addService() {
            const data = {
                action: 'add',
                icon: document.getElementById('s_icon').value,
                title: document.getElementById('s_title').value,
                desc: document.getElementById('s_desc').value
            };
            if(!data.icon || !data.title || !data.desc) { alert("Fill all service fields!"); return; }
            try {
                const res = await fetch('manage_services.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data) });
                const result = await res.json();
                if(result.success) location.reload(); else alert(result.message);
            } catch(e) { console.error(e); }
        }
        async function deleteService(id) {
            if(!confirm("Delete this service?")) return;
            try {
                const res = await fetch('manage_services.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({action: 'delete', id: id}) });
                const result = await res.json();
                if(result.success) location.reload(); else alert(result.message);
            } catch(e) { console.error(e); }
        }

        // --- 9. GLOBAL SETTINGS ---
        async function saveSettings() {
            try {
                const data = {
                    contact_phone: document.getElementById('set_phone').value,
                    contact_email: document.getElementById('set_email').value,
                    contact_address: document.getElementById('set_address').value,
                    youtube_link: document.getElementById('set_youtube').value,
                    whatsapp_number: document.getElementById('set_whatsapp').value,
                    instagram_link: document.getElementById('set_instagram').value,
                    linkedin_link: document.getElementById('set_linkedin').value,
                    facebook_link: document.getElementById('set_facebook').value,
                    github_link: document.getElementById('set_github').value,
					hero_title: document.getElementById('set_hero_title').value, //
    				hero_subtitle: document.getElementById('set_hero_subtitle').value, //
    				hero_image: document.getElementById('set_hero_image').value, //
    				lp_hero_badge: document.getElementById('set_lp_badge').value, //
    				lp_hero_title: document.getElementById('set_lp_title').value, //
    				lp_hero_subtitle: document.getElementById('set_lp_subtitle').value, //
    				lp_stat1_value: document.getElementById('set_lp_stat1_val').value, //
    				lp_stat1_label: document.getElementById('set_lp_stat1_lbl').value, //
    				lp_stat2_value: document.getElementById('set_lp_stat2_val').value, //
    				lp_stat2_label: document.getElementById('set_lp_stat2_lbl').value, 
    				lp_testimonial: document.getElementById('set_lp_testimonial').value, 
    				lp_author: document.getElementById('set_lp_author').value
                };
                const res = await fetch('update_settings.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data) });
                const result = await res.json();
                alert(result.message);
                if(result.success) location.reload();
            } catch(error) { console.error(error); }
        }

        // --- 10. PASSWORD ---
        async function changeAdminPassword() {
            const targetUser = document.getElementById('target_admin_user').value;
            const newPass = document.getElementById('new_admin_pass').value;
            if(!newPass) { alert("Enter new password!"); return; }
            try {
                const res = await fetch('change_password.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({target_username: targetUser, new_password: newPass}) });
                const result = await res.json();
                alert(result.message);
                if(result.success) { document.getElementById('new_admin_pass').value = ''; document.getElementById('target_admin_user').value = ''; }
            } catch(error) { console.error(error); }
        }

        // --- 11. TEAM MANAGEMENT ---
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) { document.getElementById('photo_preview').src = e.target.result; }
                reader.readAsDataURL(input.files[0]);
            }
        }
        function addNewAdminWithPhoto() {
    const user = document.getElementById('new_user_name').value;
    const pass = document.getElementById('new_user_pass').value;
    const role = document.getElementById('new_user_role').value;
    const photo = document.getElementById('new_user_photo').files[0];

    // Meta tag se CSRF token nikalna
    const tokenTag = document.querySelector('meta[name="csrf-token"]');
    if (!tokenTag) {
        alert("Security Error: CSRF Token missing on the page!");
        return;
    }
    const csrfToken = tokenTag.getAttribute('content');

    if(!user || !pass || !role){ 
        alert("Fill required fields!"); 
        return; 
    }

    let formData = new FormData();
    formData.append('new_user_name', user); 
    formData.append('new_user_pass', pass);
    formData.append('new_user_role', role); 
    if(photo) formData.append('new_user_photo', photo); 

    // Fetch request mein Header (X-CSRF-TOKEN) bhej rahe hain
    fetch('add_admin.php', { 
        method: 'POST', 
        headers: {
            'X-CSRF-TOKEN': csrfToken // 👈 Ye add kiya hai
        },
        body: formData 
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success'){ 
            alert(data.message); 
            location.reload(); 
        } else { 
            alert('Error: ' + data.message); 
        }
    })
    .catch(e => {
        console.error(e);
        alert("Network Error!");
    });
}

        // --- 12. EMPLOYEE TOGGLES & PHOTOS ---
        async function quickToggleUser(username, newStatus) {
            if(!confirm("Are you sure?")) return;
            try {
                const res = await fetch('toggle_access.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({ username: username, status: newStatus }) });
                const result = await res.json();
                alert(result.message);
                if(result.success) location.reload();
            } catch(error) { console.error(error); }
        }

        function triggerEmpPhotoUpdate(adminId) {
            const fileInput = document.getElementById('hidden_photo_input_' + adminId);
            if (fileInput) fileInput.click();
        }
        async function handleEmpPhotoUpload(input, adminId) {
            if (!input.files || !input.files[0]) return; 
            if (!confirm("Update profile picture?")) { input.value = ''; return; }
            let formData = new FormData();
            formData.append('target_admin_id', adminId); formData.append('new_profile_pic', input.files[0]);  
            try {
                const res = await fetch('update_profile_pic.php', { method: 'POST', body: formData });
                const result = await res.json();
                alert(result.message);
                if (result.success) location.reload(); else input.value = '';
            } catch (error) { console.error(error); input.value = ''; }
        }
        async function deleteUser(username) {
            if(!confirm("Permanently delete " + username + "?")) return;
            try {
                const res = await fetch('delete_admin.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({ username: username }) });
                const result = await res.json();
                alert(result.message);
                if(result.success) location.reload();
            } catch(error) { console.error(error); }
        }

        // --- 13. SEO & TESTIMONIALS ---
        async function saveSEOSettings() {
            try {
                const data = {
                    seo_title: document.getElementById('seo_title').value,
                    seo_description: document.getElementById('seo_desc').value,
                    seo_keywords: document.getElementById('seo_keys').value
                };
                const res = await fetch('update_settings.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data) });
                const result = await res.json();
                alert("SEO Info: " + result.message);
                if(result.success) location.reload();
            } catch(error) { console.error(error); }
        }

        async function addTestimonial() {
            const name = document.getElementById('t_name').value;
            const desig = document.getElementById('t_desig').value;
            const msg = document.getElementById('t_msg').value;
            const img = document.getElementById('t_image').files[0];
            if(!name || !desig || !msg) { alert("Required fields missing!"); return; }
            const formData = new FormData();
            formData.append('action', 'add'); formData.append('name', name);
            formData.append('designation', desig); formData.append('message', msg);
            if (img) formData.append('image', img);
            try {
                const res = await fetch('manage_testimonials.php', { method: 'POST', body: formData });
                const result = await res.json();
                if(result.success) { alert(result.message); location.reload(); } else alert(result.message);
            } catch(e) { console.error(e); }
        }
        async function deleteTestimonial(id) {
            if(!confirm("Delete this review?")) return;
            try {
                const res = await fetch('manage_testimonials.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({action: 'delete', id: id}) });
                const result = await res.json();
                if(result.success) location.reload();
            } catch(e) { console.error(e); }
        }
        async function toggleStatus(id, type) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    try {
        const res = await fetch('toggle_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ id: id, type: type })
        });

        const result = await res.json();
        if (result.success) {
            location.reload(); // Badlav dikhane ke liye page refresh
        } else {
            alert("❌ Error: " + result.message);
        }
    } catch (e) {
        alert("Network Error!");
    }
}

        // --- 14. ANTI-BACK BUTTON SECURITY ---
        window.history.pushState(null, "", window.location.href);
        window.onpopstate = function() { window.location.replace("logout.php"); };
    </script>
</body>
</html>