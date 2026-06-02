<style>
    .bg-main {
        background-color: #020617;
        background-image: 
            radial-gradient(at 0% 0%, rgba(59, 130, 246, 0.12) 0px, transparent 50%),
            radial-gradient(at 100% 100%, rgba(37, 99, 235, 0.08) 0px, transparent 50%);
    }

    @keyframes floating {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
    }
    .animate-float { animation: floating 5s ease-in-out infinite; }

    .text-glow {
        text-shadow: 0 0 40px rgba(59, 130, 246, 0.3);
    }

    .btn-glass {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn-glass:hover {
        background: #3b82f6;
        box-shadow: 0 0 40px rgba(59, 130, 246, 0.4);
        transform: scale(1.05);
        border-color: #60a5fa;
    }
</style>

<div class="h-screen bg-main flex flex-col items-center justify-center text-center px-6 relative overflow-hidden">
    
    <div class="absolute w-[500px] h-[500px] bg-blue-600/10 blur-[120px] rounded-full -top-20 -left-20 animate-pulse"></div>
    <div class="absolute w-[400px] h-[400px] bg-indigo-600/10 blur-[100px] rounded-full -bottom-20 -right-20 opacity-50"></div>

    <div class="z-10 space-y-10">
        <div class="animate-float">
            <h1 class="text-[90px] md:text-[140px] font-black tracking-tighter italic leading-none text-white text-glow">
                <span class="lowercase text-blue-500">i</span><span class="uppercase">attendance</span><span class="text-blue-500">.</span>
            </h1>
            
            <div class="flex items-center justify-center gap-4 opacity-60 mt-4">
                <div class="h-[1px] w-8 bg-blue-500"></div>
                <p class="text-blue-400 tracking-[0.6em] uppercase text-[10px] font-bold">
                    Kanto Konsepts Incorporated
                </p>
                <div class="h-[1px] w-8 bg-blue-500"></div>
            </div>
        </div>

        <div class="pt-8">
            <a href="?view=login" class="btn-glass px-16 py-6 rounded-full text-white font-black uppercase text-xs tracking-[0.3em] inline-flex items-center gap-4">
                <span>Enter Workstation</span>
                <i class="fas fa-chevron-right text-[10px] opacity-50"></i>
            </a>
        </div>

        <div class="absolute bottom-12 left-1/2 -translate-x-1/2 flex items-center gap-3 opacity-40">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
            </span>
            <span class="text-[9px] text-white uppercase font-black tracking-widest">System Online</span>
        </div>
    </div>
</div>