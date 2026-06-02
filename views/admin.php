<?php
/** @var mysqli $conn */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: index.php?view=login");
    exit();
}

$admin_id = $_SESSION['staff_id'];
$admin_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Admin';
$today_full = date('F d, Y'); 
$today_db = date('Y-m-d');

// --- DYNAMIC DASHBOARD LABELS FETCHING ---
$labels = [];
$label_query = mysqli_query($conn, "SELECT label_key, label_text FROM dashboard_labels");
if ($label_query) {
    while ($row = mysqli_fetch_assoc($label_query)) {
        $labels[$row['label_key']] = $row['label_text'];
    }
}

$lbl_total_personnel = isset($labels['total_personnel']) ? $labels['total_personnel'] : 'Total Personnel';
$lbl_system_admins    = isset($labels['system_admins'])    ? $labels['system_admins']    : 'System Admins';
$lbl_regular_staff    = isset($labels['regular_staff'])    ? $labels['regular_staff']    : 'Regular Staff';
$lbl_on_duty_today    = isset($labels['on_duty_today'])    ? $labels['on_duty_today']    : 'On-Duty Today';

$total_emp = mysqli_num_rows(mysqli_query($conn, "SELECT employee_id FROM employees"));
$total_admin = mysqli_num_rows(mysqli_query($conn, "SELECT employee_id FROM employees WHERE role = 'Admin'"));
$total_staff = mysqli_num_rows(mysqli_query($conn, "SELECT employee_id FROM employees WHERE role = 'Staff'"));

$on_duty = mysqli_num_rows(mysqli_query($conn, "SELECT attendance_id FROM attendances WHERE attendance_date = '$today_db' AND (time_out IS NULL OR time_out LIKE '0000-00-00%' OR time_out = '')"));

$present_today = mysqli_num_rows(mysqli_query($conn, "SELECT attendance_id FROM attendances WHERE attendance_date = '$today_db'"));
$absent_today = max(0, $total_emp - $present_today);

$days = [];
$counts = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $days[] = date('D', strtotime($date));
    $q = mysqli_query($conn, "SELECT attendance_id FROM attendances WHERE attendance_date = '$date'");
    $counts[] = mysqli_num_rows($q);
}

$males = mysqli_num_rows(mysqli_query($conn, "SELECT employee_id FROM employees WHERE gender_id = 1"));
$females = mysqli_num_rows(mysqli_query($conn, "SELECT employee_id FROM employees WHERE gender_id = 2"));

$check_att = mysqli_query($conn, "SELECT * FROM attendances WHERE employee_id = '$admin_id' AND attendance_date = '$today_db' ORDER BY attendance_id DESC LIMIT 1");
$status = mysqli_fetch_assoc($check_att);

$has_in = ($status && !empty($status['time_in']) && !str_starts_with($status['time_in'], '0000-00-00'));
$has_out = ($status && !empty($status['time_out']) && !str_starts_with($status['time_out'], '0000-00-00'));
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    .label-pro { display: block; font-size: 10px; font-weight: 900; text-transform: uppercase; color: #64748b; margin-bottom: 6px; font-style: italic; }
    .input-pro { background: rgba(255, 255, 255, 0.05); color: #fff; border: 1px solid rgba(255,255,255,0.1); padding: 1.2rem; border-radius: 1rem; width: 100%; outline: none; transition: 0.3s; }
    .input-pro:focus { border-color: #3b82f6; background: rgba(59, 130, 246, 0.05); }
    .btn-gradient { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; cursor: pointer; transition: 0.3s; }
    .btn-gradient:hover { filter: brightness(1.1); transform: translateY(-2px); }
    .glass-ui { backdrop-filter: blur(24px); background: rgba(3, 7, 18, 0.8); }
    .nav-btn { cursor: pointer; transition: all 0.3s ease; border: none; outline: none; }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
    input[type="time"]::-webkit-calendar-picker-indicator, input[type="date"]::-webkit-calendar-picker-indicator { filter: invert(1); cursor: pointer; }
</style>

<div class="flex min-h-screen bg-[#030712]">
    
    <aside class="w-80 p-12 fixed h-full flex flex-col bg-[#030712] border-r border-white/5 z-[999]">
        <div class="mb-20 px-2 text-white">
            <h1 class="text-4xl font-black italic uppercase tracking-tighter">IATTENDANCE</h1>
            <div class="flex items-center gap-2.5 mt-2.5 text-blue-500">
                <div class="h-[3px] w-10 bg-current rounded-full"></div>
                <span class="text-[10px] font-black uppercase tracking-[0.5em]">SYSTEM ADMIN</span>
            </div>
        </div>
        <nav class="space-y-4 flex-1">
            <button onclick="switchTab('analytics')" id="b-analytics" class="nav-btn w-full p-6 bg-blue-600 text-white rounded-[2.5rem] text-[15px] font-black uppercase flex items-center gap-4 shadow-2xl">
                <i class="fas fa-chart-pie"></i> ANALYTICS HUB
            </button>
            <button onclick="switchTab('staff')" id="b-staff" class="nav-btn w-full p-6 text-slate-500 hover:bg-white/5 rounded-[2.5rem] text-[15px] font-black uppercase flex items-center gap-4">
                <i class="fas fa-users-viewfinder"></i> PERSONNEL MASTER
            </button>
            <button onclick="switchTab('logs')" id="b-logs" class="nav-btn w-full p-6 hover:bg-white/5 rounded-[2.5rem] text-[15px] font-black uppercase text-slate-500 flex items-center gap-4">
                <i class="fas fa-tower-broadcast"></i> ATTENDANCE LOGS
            </button>
            <button onclick="switchTab('myatt')" id="b-my-att" class="nav-btn w-full p-6 hover:bg-white/5 rounded-[2.5rem] text-[15px] font-black uppercase text-slate-500 flex items-center gap-4">
                <i class="fas fa-fingerprint"></i> MY ATTENDANCE
            </button>
        </nav>
        <div class="pt-8 border-t border-white/5">
            <a href="index.php?action=logout" class="w-full p-6 text-rose-500 text-[15px] font-black uppercase flex items-center gap-4 hover:bg-rose-500/10 rounded-[1.5rem]">
                <i class="fas fa-power-off"></i> SIGN OUT
            </a>
        </div>
    </aside>

    <main class="ml-80 flex-1 p-20 relative z-10 custom-scrollbar overflow-y-auto">
        
        <div id="analyticsSec" class="sec-content">
            <h2 class="text-[85px] font-black tracking-tighter uppercase italic text-white leading-[0.9] mb-16">SYSTEM <br> ANALYTICS</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
                <div class="glass-ui p-10 rounded-[3rem] border border-white/10 relative overflow-hidden group">
                    <p class="label-pro"><?= htmlspecialchars($lbl_total_personnel) ?></p>
                    <h3 class="text-6xl font-black text-white italic"><?= $total_emp ?></h3>
                    <i class="fas fa-users absolute -right-4 -bottom-4 text-7xl text-white/5"></i>
                </div>
                <div class="glass-ui p-10 rounded-[3rem] border border-white/10 relative overflow-hidden group">
                    <p class="label-pro text-blue-500"><?= htmlspecialchars($lbl_system_admins) ?></p>
                    <h3 class="text-6xl font-black text-blue-500 italic"><?= $total_admin ?></h3>
                    <i class="fas fa-user-shield absolute -right-4 -bottom-4 text-7xl text-white/5"></i>
                </div>
                <div class="glass-ui p-10 rounded-[3rem] border border-white/10 relative overflow-hidden group">
                    <p class="label-pro"><?= htmlspecialchars($lbl_regular_staff) ?></p>
                    <h3 class="text-6xl font-black text-white italic"><?= $total_staff ?></h3>
                    <i class="fas fa-user-tie absolute -right-4 -bottom-4 text-7xl text-white/5"></i>
                </div>
                <div class="glass-ui p-10 rounded-[3rem] border border-white/10 relative overflow-hidden group">
                    <p class="label-pro text-emerald-500"><?= htmlspecialchars($lbl_on_duty_today) ?></p>
                    <h3 class="text-6xl font-black text-emerald-500 italic"><?= $on_duty ?></h3>
                    <i class="fas fa-stopwatch absolute -right-4 -bottom-4 text-7xl text-white/5 animate-pulse"></i>
                </div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="glass-ui p-12 rounded-[3.5rem] border border-white/10 hover:border-emerald-500/30 transition-all duration-300 flex flex-col justify-between min-h-[460px]">
                    <p class="label-pro mb-4 text-emerald-400 font-black"><i class="fas fa-calendar-check mr-2"></i> Daily Attendance Rate</p>
                    <div class="relative w-full flex-1 flex items-center justify-center min-h-[280px]">
                        <canvas id="chartDaily" class="w-full h-full"></canvas>
                    </div>
                </div>
                <div class="glass-ui p-12 rounded-[3.5rem] border border-white/10 hover:border-blue-500/30 transition-all duration-300 flex flex-col justify-between min-h-[460px]">
                    <p class="label-pro mb-4 text-blue-400 font-black"><i class="fas fa-chart-bar mr-2"></i> Weekly Entry Traffic</p>
                    <div class="relative w-full flex-1 flex items-center justify-center min-h-[280px]">
                        <canvas id="chartWeekly" class="w-full h-full"></canvas>
                    </div>
                </div>
                <div class="glass-ui p-12 rounded-[3.5rem] border border-white/10 hover:border-pink-500/30 transition-all duration-300 flex flex-col justify-between min-h-[460px]">
                    <p class="label-pro mb-4 text-pink-400 font-black"><i class="fas fa-venus-mars mr-2"></i> Personnel Diversity</p>
                    <div class="relative w-full flex-1 flex items-center justify-center min-h-[280px]">
                        <canvas id="chartGender" class="w-full h-full"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div id="staffSec" class="sec-content hidden">
            <div class="flex justify-between items-end mb-16">
                <h2 class="text-[85px] font-black tracking-tighter uppercase italic text-white leading-[0.9]">PERSONNEL <br> MASTER</h2>
                <button onclick="location.href='index.php?view=register&from=admin'" class="px-10 py-6 btn-gradient rounded-[2rem] text-[14px] font-black uppercase flex items-center gap-4 shadow-xl active:scale-95 border-none">
                    <i class="fas fa-user-plus"></i> NEW ENROLLMENT
                </button>
            </div>
            <div class="glass-ui rounded-[3.5rem] overflow-hidden border border-white/10">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-white/[0.03]">
                            <th class="p-8 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-white/5">Full Name</th>
                            <th class="p-8 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-white/5">Username</th>
                            <th class="p-8 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-white/5 text-center">Gender</th>
                            <th class="p-8 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-white/5 text-center">Position</th>
                            <th class="p-8 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-white/5 text-center">Work Shift</th>
                            <th class="p-8 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-white/5 text-right">Operations</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php
                        $get_emps = mysqli_query($conn, "SELECT e.*, p.position_name, g.gender_name 
                                                         FROM employees e 
                                                         LEFT JOIN positions p ON e.position_id = p.position_id 
                                                         LEFT JOIN genders g ON e.gender_id = g.gender_id 
                                                         ORDER BY e.employee_id DESC");
                        while($e = mysqli_fetch_assoc($get_emps)):
                        ?>
                        <tr class="hover:bg-white/[0.02] text-white transition-all">
                            <td class="p-8 font-black text-xl italic uppercase"><?= $e['first_name'].' '.$e['last_name'] ?></td>
                            <td class="p-8"><span class="text-blue-500 font-bold text-xs uppercase tracking-tighter">@<?= $e['username'] ?></span></td>
                            <td class="p-8 text-center text-xs font-bold italic uppercase"><?= isset($e['gender_name']) ? $e['gender_name'] : 'N/A' ?></td>
                            <td class="p-8 text-center"><span class="px-3 py-1 rounded-full border border-white/10 text-[9px] font-black text-slate-400 uppercase"><?= $e['position_name'] ?></span></td>
                            <td class="p-8 text-center font-mono text-xs text-slate-500">
                                <?= date('h:i A', strtotime($e['shift_start'])) ?> - <?= date('h:i A', strtotime($e['shift_end'])) ?>
                            </td>
                            <td class="p-8 text-right">
                                <div class="flex justify-end gap-2">
                                    <button onclick='openUpdateModal(<?= json_encode($e) ?>)' class="w-10 h-10 glass-ui text-blue-400 rounded-xl flex items-center justify-center border-none cursor-pointer hover:bg-blue-600 hover:text-white transition-all"><i class="fas fa-pen-nib"></i></button>
                                    <button onclick="deleteFunc(<?= $e['employee_id'] ?>)" class="w-10 h-10 glass-ui text-rose-500 rounded-xl flex items-center justify-center border-none cursor-pointer hover:bg-rose-600 hover:text-white transition-all"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="logsSec" class="sec-content hidden">
            <h2 class="text-[85px] font-black tracking-tighter uppercase italic text-white leading-[0.9] mb-16">ATTENDANCE <br> LOGS</h2>
            <div class="glass-ui rounded-[3.5rem] overflow-hidden border border-white/10">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-white/[0.03]">
                            <th class="p-8 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-white/5">Personnel Name</th>
                            <th class="p-8 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-white/5 text-center">Log Date</th>
                            <th class="p-8 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-white/5 text-center">Time In</th>
                            <th class="p-8 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-white/5 text-center">Time Out</th>
                            <th class="p-8 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-white/5 text-right">Shift Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-white">
                        <?php
                        $logs = mysqli_query($conn, "SELECT a.*, e.first_name, e.last_name FROM attendances a JOIN employees e ON a.employee_id = e.employee_id ORDER BY a.attendance_id DESC");
                        while($l = mysqli_fetch_assoc($logs)):
                        ?>
                        <tr class="hover:bg-white/[0.02]">
                            <td class="p-8 font-black italic uppercase text-lg"><?= $l['first_name'].' '.$l['last_name'] ?></td>
                            <td class="p-8 text-center text-xs font-bold italic uppercase"><?= date('M d, Y', strtotime($l['attendance_date'])) ?></td>
                            <td class="p-8 text-center font-mono text-green-400 font-black"><?= date('h:i A', strtotime($l['time_in'])) ?></td>
                            
                            <td class="p-8 text-center font-mono text-rose-400 font-black">
                                <?= ($l['time_out'] && !str_starts_with($l['time_out'], '0000-00-00')) ? date('h:i A', strtotime($l['time_out'])) : '--:--' ?>
                            </td>
                            
                            <td class="p-8 text-right">
                                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase border <?= ($l['time_out'] && !str_starts_with($l['time_out'], '0000-00-00')) ? 'border-green-500 text-green-500 bg-green-500/5' : 'border-amber-500 text-amber-500 bg-amber-500/5 animate-pulse' ?>">
                                    <?= ($l['time_out'] && !str_starts_with($l['time_out'], '0000-00-00')) ? 'COMPLETED' : 'ON-DUTY' ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="myAttSec" class="sec-content hidden">
            <div class="flex flex-col items-center justify-center min-h-[70vh]">
                <div class="text-center mb-12">
                    <h2 id="liveClock" class="text-[140px] font-black tracking-tighter text-white leading-none italic uppercase drop-shadow-[0_0_30px_rgba(59,130,246,0.3)]">00:00:00</h2>
                    <p class="text-blue-500 font-black uppercase tracking-[0.4em] text-sm mt-4"><?= strtoupper($today_full) ?></p>
                </div>
                <div class="glass-ui p-20 rounded-[4rem] border border-white/10 text-center w-full max-w-2xl shadow-2xl">
                    <h3 class="text-white text-4xl font-black uppercase italic mb-12">WELCOME, <span class="text-blue-600"><?= $admin_name ?></span>!</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <?php if (!$has_in): ?>
                            <button onclick="location.href='index.php?action=log_attendance&type=Time In'" class="p-12 bg-emerald-500/10 hover:bg-emerald-600 border-none rounded-[3rem] text-emerald-500 hover:text-white font-black italic uppercase transition-all cursor-pointer">Log Time In</button>
                        <?php else: ?>
                            <div class="p-12 bg-white/5 rounded-[3rem] border border-white/5 text-white">
                                <p class="label-pro">Shift In At</p>
                                <p class="text-3xl font-mono font-black italic"><?= date('h:i A', strtotime($status['time_in'])) ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if (!$has_out): ?>
                            <button onclick="location.href='index.php?action=log_attendance&type=Time Out'" <?= !$has_in ? 'disabled style="opacity: 0.3; cursor: not-allowed;"' : '' ?> class="p-12 bg-rose-500/10 hover:bg-rose-600 border-none rounded-[3rem] text-rose-500 hover:text-white font-black italic uppercase transition-all cursor-pointer">Log Time Out</button>
                        <?php else: ?>
                            <div class="p-12 bg-white/5 rounded-[3rem] border border-white/5 text-white">
                                <p class="label-pro">Shift Out At</p>
                                <p class="text-3xl font-mono font-black italic"><?= date('h:i A', strtotime($status['time_out'])) ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<div id="updateModal" class="hidden fixed inset-0 z-[1001] items-center justify-center bg-[#030712]/95 backdrop-blur-xl p-6">
    <div class="glass-ui w-full max-w-2xl rounded-[3.5rem] p-16 border border-white/10 text-white shadow-3xl">
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-4xl font-black italic uppercase tracking-tighter">Edit <span class="text-blue-600">Personnel</span></h2>
            <button onclick="$('#updateModal').addClass('hidden').removeClass('flex')" class="text-slate-500 hover:text-white text-5xl border-none bg-transparent cursor-pointer">&times;</button>
        </div>
        <form id="formUpdateStaff" class="grid grid-cols-2 gap-8">
            <input type="hidden" name="emp_id" id="upd_id">
            <div class="space-y-6">
                <div>
                    <label class="label-pro">First Name</label>
                    <input name="fname" id="upd_fname" class="input-pro" required maxlength="45" oninput="this.value = this.value.replace(/[^a-zA-Z\sñÑ-]/g, '').slice(0, 45)">
                </div>
                <div>
                    <label class="label-pro">Last Name</label>
                    <input name="lname" id="upd_lname" class="input-pro" required maxlength="45" oninput="this.value = this.value.replace(/[^a-zA-Z\sñÑ-]/g, '').slice(0, 45)">
                </div>
                <div><label class="label-pro">Username</label><input name="user" id="upd_user" class="input-pro" required></div>
                <div>
                    <label class="label-pro">Position</label>
                    <select name="pos_id" id="upd_pos" class="input-pro" required>
                        <?php
                        $pos_q = mysqli_query($conn, "SELECT * FROM positions ORDER BY position_name ASC");
                        while($p = mysqli_fetch_assoc($pos_q)) echo "<option value='{$p['position_id']}'>{$p['position_name']}</option>";
                        ?>
                    </select>
                </div>
            </div>
            <div class="space-y-6">
                <div><label class="label-pro">Gender</label>
                    <select name="gender_id" id="upd_gender" class="input-pro">
                        <option value="1">Male</option>
                        <option value="2">Female</option>
                    </select>
                </div>
                <div><label class="label-pro">Birth Date</label><input type="date" name="bday" id="upd_bday" class="input-pro" required></div>
                <div><label class="label-pro">Shift Start</label><input type="time" name="shift_start" id="upd_start" class="input-pro" required></div>
                <div><label class="label-pro">Shift End</label><input type="time" name="shift_end" id="upd_end" class="input-pro" required></div>
            </div>
            <button type="submit" class="col-span-2 py-6 btn-gradient rounded-3xl font-black uppercase text-[15px] shadow-2xl mt-4">Save Profile Changes</button>
        </form>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const clockEl = document.getElementById('liveClock');
        if(clockEl) {
            clockEl.textContent = now.getHours().toString().padStart(2, '0') + ":" + 
                                 now.getMinutes().toString().padStart(2, '0') + ":" + 
                                 now.getSeconds().toString().padStart(2, '0');
        }
    }
    setInterval(updateClock, 1000);

    function switchTab(tab) {
        $('.sec-content').hide();
        $('.nav-btn').removeClass('bg-blue-600 text-white shadow-2xl').addClass('text-slate-500 hover:bg-white/5');
        
        const tabs = {
            'analytics': { sec: '#analyticsSec', btn: '#b-analytics' },
            'staff': { sec: '#staffSec', btn: '#b-staff' },
            'logs': { sec: '#logsSec', btn: '#b-logs' },
            'myatt': { sec: '#myAttSec', btn: '#b-my-att' }
        };

        $(tabs[tab].sec).fadeIn(500).removeClass('hidden');
        $(tabs[tab].btn).addClass('bg-blue-600 text-white shadow-2xl').removeClass('text-slate-500 hover:bg-white/5');
    }

    function openUpdateModal(data) {
        $('#upd_id').val(data.employee_id);
        $('#upd_fname').val(data.first_name);
        $('#upd_lname').val(data.last_name);
        $('#upd_user').val(data.username);
        $('#upd_gender').val(data.gender_id);
        $('#upd_pos').val(data.position_id);
        $('#upd_bday').val(data.birthdate);
        $('#upd_start').val(data.shift_start);
        $('#upd_end').val(data.shift_end);
        $('#updateModal').removeClass('hidden').addClass('flex');
    }

    function deleteFunc(id) {
        Swal.fire({
            title: 'PURGE RECORD?',
            text: "This cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#e11d48',
            background: '#030712', color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("index.php?action=delete_emp", { deleteIndex: id }, function(res) {
                    if(res.trim() == "success") {
                        Swal.fire('Deleted!', 'Record removed.', 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Error', res, 'error');
                    }
                });
            }
        });
    }

    $(document).ready(function() {
        updateClock();

        const today = new Date().toISOString().split('T')[0];
        $('#upd_bday').attr('max', today);
        
        $('#formUpdateStaff').on('submit', function(e) {
            e.preventDefault();

            const fname = $('#upd_fname').val();
            const lname = $('#upd_lname').val();
            const s_start = $('#upd_start').val();
            const s_end = $('#upd_end').val();
            const bday = $('#upd_bday').val();
            
            const nameRegex = /^[a-zA-Z\sñÑ-]+$/; 
            if (!nameRegex.test(fname) || !nameRegex.test(lname)) {
                Swal.fire({
                    icon: 'error',
                    title: 'INVALID NAME',
                    text: 'First and Last names must only contain letters!',
                    background: '#030712', color: '#fff'
                });
                return; 
            }

            if (bday > today) {
                Swal.fire({
                    icon: 'error',
                    title: 'INVALID DATE',
                    text: 'Birthdate cannot be a future date!',
                    background: '#030712', color: '#fff'
                });
                return;
            }

            if (s_start && s_end) {
                let start = new Date("2026-01-01 " + s_start);
                let end = new Date("2026-01-01 " + s_end);
                if (end < start) end.setDate(end.getDate() + 1);
                let diffHours = (end - start) / (1000 * 60 * 60);
                
                if (Math.round(diffHours) !== 8) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'SHIFT ERROR',
                        text: 'Total shift duration must be exactly 8 hours. Currently: ' + diffHours.toFixed(1) + ' hrs',
                        background: '#030712', color: '#fff'
                    });
                    return;
                }
            }

            $.post("index.php?action=update_emp", $(this).serialize(), function(res) {
                if(res.trim() == "success") {
                    Swal.fire({
                        icon: 'success',
                        title: 'UPDATED!',
                        text: 'Personnel profile updated successfully.',
                        background: '#030712', color: '#fff'
                    }).then(() => location.reload());
                } else {
                    Swal.fire('Error', res, 'error');
                }
            });
        });

        Chart.defaults.color = '#94a3b8'; 
        Chart.defaults.font.family = 'Inter, sans-serif';

        const baseOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        font: { size: 12, weight: 'bold' },
                        color: '#94a3b8'
                    }
                }
            }
        };

        new Chart(document.getElementById('chartDaily'), {
            type: 'doughnut',
            data: {
                labels: ['Present', 'Absent'],
                datasets: [{
                    data: [<?= $present_today ?>, <?= $absent_today ?>],
                    backgroundColor: [
                        '#10b981', 
                        '#f43f5e'  
                    ],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                ...baseOptions,
                cutout: '75%' 
            }
        });

        new Chart(document.getElementById('chartWeekly'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($days) ?>,
                datasets: [{
                    label: 'Entries',
                    data: <?= json_encode($counts) ?>,
                    backgroundColor: 'rgba(6, 182, 212, 0.25)', 
                    borderColor: '#06b6d4',                    
                    borderWidth: 2,
                    borderRadius: 8,                                                                                
                    borderSkipped: false
                }]
            },
            options: {
                ...baseOptions,
                plugins: { legend: { display: false } }, 
                scales: {
                    y: { 
                        beginAtZero: true, 
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        ticks: { color: '#64748b', font: { weight: 'bold' } }
                    },
                    x: { 
                        grid: { display: false },
                        ticks: { color: '#64748b', font: { weight: 'bold' } }
                    }
                }
            }
        });

        new Chart(document.getElementById('chartGender'), {
            type: 'pie',
            data: {
                labels: ['Male', 'Female'],
                datasets: [{
                    data: [<?= $males ?>, <?= $females ?>],
                    backgroundColor: [
                        '#3b82f6', 
                        '#ec4899'  
                    ],
                    borderWidth: 0
                }]
            },
            options: baseOptions
        });
    });
</script>