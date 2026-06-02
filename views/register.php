<style>
    .input-pro {
        background-color: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #ffffff !important;
        padding: 1rem !important;
        border-radius: 1rem !important;
        width: 100% !important;
        outline: none !important;
        transition: all 0.3s ease;
        font-size: 14px;
    }
    .input-pro:focus {
        border-color: #3b82f6 !important;
        background-color: rgba(59, 130, 246, 0.1) !important;
        box-shadow: 0 0 15px rgba(59, 130, 246, 0.2);
    }
    select.input-pro {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 1em;
    }
    input::-webkit-calendar-picker-indicator {
        filter: invert(1) brightness(100%);
        cursor: pointer;
    }
    select.input-pro option { background-color: #020617; color: white; }
    .btn-gradient { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; }
    .glass-ui { backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/blueimp-md5/2.19.0/js/md5.min.js"></script>

<div class="min-h-screen flex items-center justify-center p-6 bg-[#020617]">
    <div class="glass-ui w-full max-w-5xl rounded-[3rem] p-12 shadow-2xl relative border border-white/10 overflow-hidden">
        
        <div class="flex justify-between items-start mb-12">
            <div>
                <h2 class="text-5xl font-black tracking-tighter uppercase italic text-white leading-none">
                    ENROLL <span class="text-blue-500">PERSONNEL</span>
                </h2>
                <p class="text-slate-500 text-[10px] font-bold uppercase tracking-[0.3em] mt-3 ml-1">Complete the identity profile below</p>
            </div>
            <button onclick="window.location.href='index.php?view=admin'" class="w-10 h-10 glass-ui rounded-full flex items-center justify-center text-slate-400 hover:text-white transition-all border border-white/10">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="regForm" class="space-y-12 text-white">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                
                <div class="space-y-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-4 w-1 bg-blue-500"></div>
                        <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-400">Access Rights</h3>
                    </div>
                    <div class="space-y-4">
                        <div class="group">
                            <label class="block text-[9px] uppercase font-black text-slate-500 mb-2 ml-1 tracking-widest">
                                <i class="fas fa-user mr-1"></i> Username <span class="text-red-500 font-bold">*</span>
                            </label>
                            <input name="user" class="input-pro" placeholder="Create username" required maxlength="50">
                        </div>
                        <div class="group">
                            <label class="block text-[9px] uppercase font-black text-slate-500 mb-2 ml-1 tracking-widest">
                                <i class="fas fa-key mr-1"></i> Password <span class="text-red-500 font-bold">*</span>
                            </label>
                            <input id="reg_pass" name="pass" type="password" class="input-pro mb-2" placeholder="••••••••" required maxlength="70">
                            
                            <div class="p-3 bg-black/20 border border-white/5 rounded-xl grid grid-cols-1 gap-1.5 text-[10px] font-bold text-slate-500 transition-all duration-300">
                                <div id="chk-length" class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark text-red-500/80 transition-all"></i> Minimum 8 characters</div>
                                <div id="chk-lowercase" class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark text-red-500/80 transition-all"></i> Small letter (a-z)</div>
                                <div id="chk-uppercase" class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark text-red-500/80 transition-all"></i> Capital letter (A-Z)</div>
                                <div id="chk-number" class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark text-red-500/80 transition-all"></i> Number digit (0-9)</div>
                                <div id="chk-special" class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark text-red-500/80 transition-all"></i> Special character (@$!%*?&)</div>
                            </div>
                        </div>
                        <div class="group">
                            <label class="block text-[9px] uppercase font-black text-slate-500 mb-2 ml-1 tracking-widest">
                                <i class="fas fa-key mr-1"></i> Confirm Password <span class="text-red-500 font-bold">*</span>
                            </label>
                            <input id="reg_confirm_pass" type="password" class="input-pro" placeholder="••••••••" required maxlength="70">
                        </div>
                        <div class="group">
                            <label class="block text-[9px] uppercase font-black text-slate-500 mb-2 ml-1 tracking-widest">
                                <i class="fas fa-envelope mr-1"></i> Email Address <span class="text-red-500 font-bold">*</span>
                            </label>
                            <input type="email" name="email" id="reg_email" class="input-pro" placeholder="email@example.com" required maxlength="60">
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-4 w-1 bg-blue-500"></div>
                        <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-400">Biometric Profile</h3>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[9px] uppercase font-black text-slate-500 mb-2 tracking-widest">First Name <span class="text-red-500 font-bold">*</span></label>
                            <input name="fname" class="input-pro" placeholder="Juan" required maxlength="45" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '').slice(0, 45)">
                        </div>
                        <div>
                            <label class="block text-[9px] uppercase font-black text-slate-500 mb-2 tracking-widest">Last Name <span class="text-red-500 font-bold">*</span></label>
                            <input name="lname" class="input-pro" placeholder="Dela Cruz" required maxlength="45" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '').slice(0, 45)">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[9px] uppercase font-black text-slate-500 mb-2 tracking-widest">Gender <span class="text-red-500 font-bold">*</span></label>
                            <select name="gender_id" class="input-pro" required>
                                <option value="1">Male</option>
                                <option value="2">Female</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[9px] uppercase font-black text-slate-500 mb-2 tracking-widest">Birth Date <span class="text-red-500 font-bold">*</span></label>
                            <input name="bday" id="bday_input" type="date" class="input-pro" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[9px] uppercase font-black text-slate-500 mb-2 tracking-widest">Home Address <span class="text-red-500 font-bold">*</span></label>
                        <input name="address" class="input-pro" placeholder="Street, City, Country" required>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="h-4 w-1 bg-blue-500"></div>
                        <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-400">Work Assignment</h3>
                    </div>
                    <div>
                        <label class="block text-[9px] uppercase font-black text-slate-500 mb-2 tracking-widest">Official Designation <span class="text-red-500 font-bold">*</span></label>
                        <select name="pos_id" id="pos_select" class="input-pro" required>
                            <option value="" disabled selected>Select Access Level & Position</option>
                            <optgroup label="── ADMINISTRATIVE ──">
                                <option value="6">Admin - System Administrator</option>
                                <option value="4">Admin - Product Manager</option>
                            </optgroup>
                            <optgroup label="── STAFF ──">
                                <option value="1">Staff - Software Engineer</option>
                                <option value="2">Staff - Senior Full Stack Developer</option>
                            </optgroup>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[9px] uppercase font-black text-slate-500 mb-2 tracking-widest">Employment Date <span class="text-red-500 font-bold">*</span></label>
                        <input name="hired" id="hired_input" type="date" class="input-pro" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[9px] uppercase font-black text-slate-500 mb-2 tracking-widest">Shift Start <span class="text-red-500 font-bold">*</span></label>
                            <input name="s_start" id="s_start" type="time" class="input-pro" required>
                        </div>
                        <div>
                            <label class="block text-[9px] uppercase font-black text-slate-500 mb-2 tracking-widest">Shift End <span class="text-red-500 font-bold">*</span></label>
                            <input name="s_end" id="s_end" type="time" class="input-pro" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-white/5">
                <button type="button" onclick="addFunc()" class="w-full py-6 btn-gradient rounded-2xl text-[12px] font-black uppercase tracking-[0.3em] flex items-center justify-center gap-4 transition-all hover:scale-[1.01] active:scale-[0.98]">
                    <i class="fas fa-cloud-arrow-up text-lg"></i> Deploy Personnel Registration
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        const today = new Date().toISOString().split('T')[0];
        $('#bday_input').attr('max', today);
        $('#hired_input').attr('max', today);

        $('#reg_pass').on('input', function() {
            let val = $(this).val();

            if (val.length >= 8) { updateRule('#chk-length', true); } else { updateRule('#chk-length', false); }

            if (/[a-z]/.test(val)) { updateRule('#chk-lowercase', true); } else { updateRule('#chk-lowercase', false); }

            if (/[A-Z]/.test(val)) { updateRule('#chk-uppercase', true); } else { updateRule('#chk-uppercase', false); }

            if (/\d/.test(val)) { updateRule('#chk-number', true); } else { updateRule('#chk-number', false); }

            if (/[@$!%*?&]/.test(val)) { updateRule('#chk-special', true); } else { updateRule('#chk-special', false); }
        });

        function updateRule(targetId, isValid) {
            let element = $(targetId);
            let icon = element.find('i');
            if (isValid) {
                element.removeClass('text-slate-500').addClass('text-green-400');
                icon.removeClass('fa-circle-xmark text-red-500/80').addClass('fa-circle-check text-green-400');
            } else {
                element.removeClass('text-green-400').addClass('text-slate-500');
                icon.removeClass('fa-circle-check text-green-400').addClass('fa-circle-xmark text-red-500/80');
            }
        }
    });

    window.addFunc = function() {
        if($('#pos_select').val() == null) {
            Swal.fire({ title: 'Missing Info', text: 'Please select a Position.', icon: 'warning', background: '#030712', color: '#fff', confirmButtonColor: '#3b82f6' });
            return;
        }

        if(!document.getElementById('regForm').checkValidity()){
            document.getElementById('regForm').reportValidity();
            return;
        }

        const password = $('#reg_pass').val();
        const confirmPassword = $('#reg_confirm_pass').val();

        const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

        if (!passwordRegex.test(password)) {
            Swal.fire({ 
                title: 'Weak Password', 
                text: 'Password must meet all criteria shown below the field.', 
                icon: 'warning', 
                background: '#030712', 
                color: '#fff',
                confirmButtonColor: '#3b82f6'
            });
            return;
        }

        if (password !== confirmPassword) {
            Swal.fire({ 
                title: 'Password Mismatch', 
                text: 'The password and confirm password fields do not match.', 
                icon: 'warning', 
                background: '#030712', 
                color: '#fff',
                confirmButtonColor: '#3b82f6'
            });
            return;
        }

        const start = $('#s_start').val();
        const end = $('#s_end').val();
        if (start && end) {
            const startTime = new Date("2026-01-01 " + start);
            let endTime = new Date("2026-01-01 " + end);
            if (endTime < startTime) endTime.setDate(endTime.getDate() + 1);
            const diff = (endTime - startTime) / 1000 / 60 / 60;
            if (diff !== 8) {
                Swal.fire({ title: 'Invalid Shift', text: 'Shift must be exactly 8 hours. Current: ' + diff + ' hrs', icon: 'warning', background: '#030712', color: '#fff' });
                return;
            }
        }

        let passField = $('input[name="pass"]');
        let originalPass = passField.val();
        let hashedPass = md5(originalPass);
        passField.val(hashedPass); 
        let formData = $('#regForm').serialize();
        formData += "&plain_pass=" + encodeURIComponent(originalPass);
        passField.val(originalPass); 

        $.ajax({
            type: "POST",
            url: "index.php?action=save_reg", 
            data: formData,
            beforeSend: function() {
                Swal.fire({
                    title: 'Deploying...',
                    text: 'Registering personnel and securing identity.',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); },
                    background: '#030712',
                    color: '#fff'
                });
            },
            success: function(response) {
                if (response.trim() == "success") {
                    Swal.fire({ title: 'Success!', text: 'Personnel deployed correctly.', icon: 'success', background: '#030712', color: '#fff', confirmButtonColor: '#3b82f6' }).then(() => { window.location.href = "index.php?view=admin"; });
                } else {
                    Swal.fire({ title: 'Deployment Failed', text: response, icon: 'error', background: '#030712', color: '#fff' });
                }
            },
            error: function() {
                Swal.fire({ title: 'System Error', text: 'Connection failed.', icon: 'error', background: '#030712', color: '#fff' });
            }
        });
    }
</script>