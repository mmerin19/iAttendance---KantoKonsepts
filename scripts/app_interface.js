function loginFunc() {

    let formData = $("#loginForm").serialize(); 
    if(!formData) formData = $("#loginFormStaff").serialize();

    $.post("index.php?action=login", formData, function(res) {
        const response = res.trim();
        
        if (response === "success") {
            window.location.href = "index.php?view=employee";
        } else if (response === "staff_blocked") {
            Swal.fire({
                icon: 'warning',
                title: 'RESTRICTED',
                text: 'Staff members cannot login through the Admin Portal.',
                background: '#030712', color: '#fff'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Login Failed',
                text: 'Invalid Username or Password.',
                background: '#030712', color: '#fff'
            });
        }
    });
}

function switchTab(t) {
    if(t == 'staff') { 
        $('#staffSec').show(); $('#logsSec').hide(); 
        $('#b-staff').addClass('bg-blue-600 shadow-blue-500/30 text-white').removeClass('text-slate-500 hover:bg-white/5'); 
        $('#b-logs').addClass('text-slate-500 hover:bg-white/5').removeClass('bg-blue-600 shadow-blue-500/30 text-white'); 
    } else { 
        $('#logsSec').show(); $('#staffSec').hide(); 
        $('#b-logs').addClass('bg-blue-600 shadow-blue-500/30 text-white').removeClass('text-slate-500 hover:bg-white/5'); 
        $('#b-staff').addClass('text-slate-500 hover:bg-white/5').removeClass('bg-blue-600 shadow-blue-500/30 text-white'); 
    }
}

function switchST(t) {
    if(t == 'clock') { 
        $('#cSection').show(); $('#hSection').hide(); 
        $('#sb1').addClass('bg-blue-600 shadow-blue-500/30 text-white').removeClass('text-slate-500 hover:bg-white/5'); 
        $('#sb2').addClass('text-slate-500 hover:bg-white/5').removeClass('bg-blue-600 shadow-blue-500/30 text-white'); 
    } else { 
        $('#hSection').show(); $('#cSection').hide(); 
        $('#sb2').addClass('bg-blue-600 shadow-blue-500/30 text-white').removeClass('text-slate-500 hover:bg-white/5'); 
        $('#sb1').addClass('text-slate-500 hover:bg-white/5').removeClass('bg-blue-600 shadow-blue-500/30 text-white'); 
    }
}

function updateClock() {
    const clockElement = document.getElementById('clock');
    if (clockElement) {
        const now = new Date();
        clockElement.innerText = now.toLocaleTimeString('en-GB', { hour12: false });
    }
}
setInterval(updateClock, 1000);

function addFunc() { 
    $.post("?action=save_reg", $("#regForm").serialize(), (r) => { 
        if(r.trim() == "success") {
            const urlParams = new URLSearchParams(window.location.search);
            const from = urlParams.get('from');
            Swal.fire({ 
                title: 'Deployment Success!', 
                text: 'New personnel identity has been registered.', 
                icon: 'success', 
                background: '#030712', 
                color: '#fff', 
                confirmButtonColor: '#3b82f6' 
            }).then(() => {
                location.href = (from === 'admin') ? "?view=admin" : "?view=login";
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Registration Failed',
                text: r,
                background: '#030712',
                color: '#fff'
            });
        }
    }); 
}

function attendance(logType) {
    $.post("index.php?action=log_attendance&type=" + logType, function(response) {
        const isError = response.includes('DENIED') || response.includes('ERROR');
        
        Swal.fire({
            title: isError ? 'ACTION HALTED' : 'LOG SUCCESS',
            text: response,
            icon: isError ? 'error' : 'success',
            background: '#020617',
            color: '#fff',
            confirmButtonColor: '#3b82f6'
        }).then(() => {
            location.reload();
        });
    });
}

function deleteFunc(index) {
    Swal.fire({
        title: 'Confirm Deletion?',
        text: "This personnel record will be permanently decommissioned from the system.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#1e293b',
        confirmButtonText: 'Confirm Delete',
        background: '#030712',
        color: '#fff'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("?action=delete_emp", { deleteIndex: index }, function(r) {
                if(r.trim() === "success") {
                    location.reload();
                }
            });
        }
    });
}