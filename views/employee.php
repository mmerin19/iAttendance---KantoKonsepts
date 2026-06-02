<?php
/** @var mysqli $conn */
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'Staff' && $_SESSION['role'] !== 'Admin')) {
    header("Location: index.php?view=login");
    exit();
}

$emp_id = $_SESSION['staff_id'];
$today = date('Y-m-d');
$check_status = mysqli_query($conn, "SELECT time_in, time_out FROM attendances WHERE employee_id = '$emp_id' AND attendance_date = '$today' LIMIT 1");
$status = mysqli_fetch_assoc($check_status);

$has_in = ($status && $status['time_in'] && !str_starts_with($status['time_in'], '0000-00-00')) ? true : false;

$has_out = ($status && $status['time_out'] && !str_starts_with($status['time_out'], '0000-00-00')) ? true : false;
?>

<div class="flex min-h-screen bg-[#030712]">
    <aside class="w-80 sidebar p-12 fixed h-full flex flex-col z-20 overflow-hidden bg-[#030712] border-r border-white/5">
        <div class="mb-20 px-2">
            <h1 class="text-4xl font-black tracking-tighter italic leading-none text-white uppercase">iAttendance</h1>
            <div class="flex items-center gap-2.5 mt-2.5">
                <div class="h-[3px] w-10 bg-blue-500 rounded-full"></div>
                <span class="text-blue-500 text-[10px] font-black uppercase tracking-[0.5em]">Personnel</span>
            </div>
        </div>

        <nav class="space-y-4 flex-1">
            <button onclick="switchST('clock')" id="sb1" class="w-full p-6 bg-blue-600 shadow-blue-500/30 rounded-[2.5rem] text-[15px] font-black uppercase tracking-widest text-white flex items-center gap-4 transition-all">
                <i class="fas fa-terminal"></i> Attendance
            </button>
            <button onclick="switchST('hist')" id="sb2" class="w-full p-6 hover:bg-white/5 rounded-[2.5rem] text-[15px] font-black uppercase tracking-widest text-slate-500 flex items-center gap-4 transition-all">
                <i class="fas fa-database"></i> My Activity
            </button>

            <?php if ($_SESSION['role'] === 'Admin'): ?>
            <div class="pt-10 mt-10 border-t border-white/5">
                <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.3em] mb-4 px-6">Administrative</p>
                <a href="index.php?view=admin" class="w-full p-6 bg-emerald-600/10 border border-emerald-500/20 hover:bg-emerald-600/20 rounded-[2.5rem] text-[15px] font-black uppercase tracking-widest text-emerald-500 flex items-center gap-4 transition-all">
                    <i class="fas fa-user-shield"></i> Admin Portal
                </a>
            </div>
            <?php endif; ?>
        </nav>

        <div class="pt-8 border-t border-white/5">
            <a href="index.php?action=logout" class="w-full p-6 text-rose-500 text-[15px] font-black uppercase tracking-widest flex items-center gap-4 hover:bg-rose-500/10 rounded-[1.5rem] transition-all">
                <i class="fas fa-right-from-bracket"></i> Sign Out
            </a>
        </div>
    </aside>

    <main class="ml-80 flex-1 p-20 flex flex-col items-center overflow-y-auto">
        <div id="cSection" class="w-full max-w-5xl mx-auto text-center transition-all duration-500 mt-10">
            <h2 class="text-7xl font-black tracking-tighter uppercase italic text-white leading-none">
                WELCOME, <span class="text-blue-400"><?= $_SESSION['full_name'] ?>!</span>
            </h2>
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.5em] mt-6">Secure Biometric Authorization System</p>

            <div class="glass-ui rounded-[5rem] p-24 mt-16 border border-white/10 shadow-2xl relative overflow-hidden bg-white/[0.02]">
                <div class="relative z-10">
                    <p id="live-date" class="text-blue-400/80 text-sm font-bold uppercase tracking-[0.5em] mb-4">FETCHING DATE...</p>
                    <h1 id="clock-display" class="text-[150px] font-black text-white tracking-tighter leading-none italic">00:00:00</h1>
                    <p class="text-blue-500/50 font-black tracking-[1em] uppercase text-xs mt-4">Real-time Server Synchronization</p>
                </div>

                <div class="grid grid-cols-2 gap-12 mt-20 relative z-10">
                    <button onclick="<?= !$has_in ? "location.href='index.php?action=log_attendance&type=Time In'" : "swalDeny('Already Clocked In', 'Your entry for today has already been recorded.')" ?>" class="group p-16 glass-ui rounded-[4rem] border <?= !$has_in ? 'border-emerald-500/20 hover:border-emerald-500/50 bg-emerald-500/5' : 'border-white/5 opacity-20 bg-white/5' ?> transition-all hover:scale-[1.02] active:scale-95">
                        <i class="fas fa-fingerprint text-7xl mb-8 <?= $has_in ? 'text-slate-500' : 'text-emerald-500' ?> group-hover:drop-shadow-[0_0_15px_rgba(16,185,129,0.5)]"></i>
                        <p class="text-white font-black uppercase tracking-widest text-sm">Authorize In</p>
                    </button>

                    <button onclick="<?= ($has_in && !$has_out) ? "location.href='index.php?action=log_attendance&type=Time Out'" : (!$has_in ? "swalDeny('Clock-in Required', 'Please authorize your entry first before clocking out.')" : "swalDeny('Already Clocked Out', 'Your exit for today has already been recorded.')") ?>" class="group p-16 glass-ui rounded-[4rem] border <?= ($has_in && !$has_out) ? 'border-rose-500/20 hover:border-rose-500/50 bg-rose-500/5' : 'border-white/5 opacity-20 bg-white/5' ?> transition-all hover:scale-[1.02] active:scale-95">
                        <i class="fas fa-right-to-bracket text-7xl mb-8 <?= ($has_in && !$has_out) ? 'text-rose-500' : 'text-slate-500' ?> group-hover:drop-shadow-[0_0_15px_rgba(244,63,94,0.5)]"></i>
                        <p class="text-white font-black uppercase tracking-widest text-sm">Authorize Out</p>
                    </button>
                </div>
            </div>
        </div>

        <div id="hSection" class="hidden w-full max-w-4xl mx-auto transition-all duration-500 mt-10">
            <div class="mb-16 text-center">
                <h2 class="text-[85px] font-black tracking-tighter uppercase italic text-white leading-[0.85]">
                    ATTENDANCE <br> <span class="text-blue-500">HISTORY</span>
                </h2>
            </div>
            <div class="space-y-8 pb-32">
                <?php 
                $get_history = mysqli_query($conn, "SELECT a.*, s.status_name FROM attendances a LEFT JOIN statuses s ON a.status_in_id = s.status_id WHERE a.employee_id = '$emp_id' ORDER BY a.attendance_date DESC, a.time_in DESC LIMIT 10");
                if(mysqli_num_rows($get_history) > 0):
                    while($log = mysqli_fetch_assoc($get_history)): ?>
                        <div class="relative bg-[#030712] border border-white/5 p-10 rounded-[2.5rem] flex items-center justify-between shadow-2xl mb-4">
                            <div class="flex items-center gap-10">
                                <div class="w-16 h-16 bg-blue-500/10 rounded-full flex items-center justify-center border border-blue-500/20">
                                    <i class="fas fa-clock text-blue-500 text-2xl"></i>
                                </div>
                                <div>
                                    <p class="text-[11px] font-black text-slate-500 uppercase tracking-[0.4em] mb-1 italic"><?= $log['status_name'] ?? 'RECORDED' ?></p>
                                    <p class="text-[11px] font-black text-white/40 uppercase tracking-[0.4em] mb-1">DATE: <?= date('M d, Y', strtotime($log['attendance_date'])) ?></p>
                                    <h3 class="text-3xl font-black text-white italic tracking-tighter uppercase">IN: <?= date('h:i A', strtotime($log['time_in'])) ?></h3>
                                    
                                    <?php if($log['time_out'] && !str_starts_with($log['time_out'], '0000-00-00')): ?>
                                        <h3 class="text-3xl font-black text-rose-500 italic tracking-tighter uppercase">OUT: <?= date('h:i A', strtotime($log['time_out'])) ?></h3>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                <?php endwhile; else: ?>
                    <p class="text-center text-slate-600 uppercase tracking-widest">No logs found.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function swalDeny(title, text) {
    Swal.fire({
        icon: 'warning',
        title: title.toUpperCase(),
        text: text,
        background: '#030712',
        color: '#fff',
        confirmButtonColor: '#3b82f6',
        customClass: { popup: 'rounded-[3rem] border border-white/10 shadow-2xl' }
    });
}

function updateClock() {
    const now = new Date();
    const dateStr = now.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }).toUpperCase();
    const timeStr = now.toLocaleTimeString('en-US', { hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' });
    document.getElementById('live-date').innerText = dateStr;
    document.getElementById('clock-display').innerText = timeStr;
}
setInterval(updateClock, 1000);
updateClock();

function switchST(view) {
    const cSection = document.getElementById('cSection');
    const hSection = document.getElementById('hSection');
    const sb1 = document.getElementById('sb1');
    const sb2 = document.getElementById('sb2');

    if(view === 'clock') {
        cSection.classList.remove('hidden');
        hSection.classList.add('hidden');
        sb1.classList.add('bg-blue-600', 'text-white');
        sb1.classList.remove('text-slate-500');
        sb2.classList.remove('bg-blue-600', 'text-white');
        sb2.classList.add('text-slate-500');
    } else {
        cSection.classList.add('hidden');
        hSection.classList.remove('hidden');
        sb2.classList.add('bg-blue-600', 'text-white');
        sb2.classList.remove('text-slate-500');
        sb1.classList.remove('bg-blue-600', 'text-white');
        sb1.classList.add('text-slate-500');
    }
}
</script>