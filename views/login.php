<div class="h-screen flex items-center justify-center p-6 bg-[#020617]"> 
    <div class="glass-ui w-full max-w-[550px] rounded-[4.5rem] p-20 text-center shadow-2xl border border-white/20">
        <div class="w-28 h-28 bg-blue-600/20 rounded-[3rem] flex items-center justify-center mx-auto mb-12 border border-blue-500/30">
            <i class="fas fa-shield-halved text-5xl text-blue-400"></i>
        </div>
        <h2 class="text-4xl font-extrabold mb-12 tracking-tight italic text-white uppercase">System Access</h2>
        
        <form id="loginForm" class="space-y-6" autocomplete="off">
            <div class="text-left">
                <label class="text-blue-400 font-bold ml-4 mb-2 block text-xs tracking-widest uppercase">Username</label>
                <input type="text" name="user" id="user_input" placeholder="Enter Your Username" class="input-pro w-full text-lg py-5 px-8 bg-slate-900/80 text-white border-white/20 placeholder:text-slate-500 rounded-3xl outline-none focus:border-blue-500 transition-all" required>
            </div>
            <div class="text-left">
                <label class="text-blue-400 font-bold ml-4 mb-2 block text-xs tracking-widest uppercase">Password</label>
                <input type="password" name="pass" id="pass_input" placeholder="Enter Your Password" class="input-pro w-full text-lg py-5 px-8 bg-slate-900/80 text-white border-white/20 placeholder:text-slate-500 rounded-3xl outline-none focus:border-blue-500 transition-all" required>
            </div>

            <div class="pt-6">
                <button type="submit" id="btn_submit" class="w-full py-8 btn-gradient rounded-[2.5rem] text-[15px] font-black uppercase tracking-[0.2em] text-white flex items-center justify-center gap-4 transition-all hover:scale-[1.02] shadow-lg shadow-blue-500/40">
                    <i class="fas fa-right-to-bracket text-2xl"></i> Sign In to Portal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#loginForm').off('submit').on('submit', function(e) {
        e.preventDefault();
        e.stopPropagation();

        const u = $('#user_input').val().trim();
        const p = $('#pass_input').val().trim();

        if(u === "" || p === "") {
            Swal.fire({
                icon: 'warning',
                title: 'Missing Info',
                text: 'Please fill out all fields.',
                background: '#030712',
                color: '#fff'
            });
            return false;
        }

        const btn = $('#btn_submit');
        const originalText = btn.html();
        
        btn.prop('disabled', true).addClass('opacity-70 cursor-not-allowed').html('<i class="fas fa-circle-notch fa-spin text-2xl"></i> Validating...');

        $.ajax({
            type: "POST",
            url: "index.php?action=login",
            data: {
                user: u,
                pass: p
            },
            cache: false,
            success: function(res) {
                const response = res.trim();
                console.log("Server Response: ", response); 

                if (response === "Admin") {
                    window.location.replace("index.php?view=admin");
                } 
                else if (response === "Staff") {
                    window.location.replace("index.php?view=employee");
                } 
                else {
                    btn.prop('disabled', false).removeClass('opacity-70 cursor-not-allowed').html(originalText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Access Denied',
                        text: 'Invalid username or password.',
                        background: '#030712',
                        color: '#fff'
                    });
                }
            },
            error: function(xhr, status, error) {
                btn.prop('disabled', false).removeClass('opacity-70 cursor-not-allowed').html(originalText);
                console.error("AJAX Error Details: ", xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'System Error',
                    text: 'Unable to reach the server. Please check your connection.',
                    background: '#030712',
                    color: '#fff'
                });
            }
        });
        
        return false;
    });
});
</script>