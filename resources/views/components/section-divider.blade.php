@props(['class' => ''])

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 select-none pointer-events-none {{ $class }}" aria-hidden="true">
    <div class="flex items-center gap-2.5">
        <!-- Vạch chính xanh đậm sang trọng ngắn nằm phía bên trái -->
        <div class="w-20 sm:w-28 h-1 rounded-full bg-gradient-to-r from-[#0c2b3d] via-[#1a4258] to-[#0284c7] shadow-[0_2px_8px_rgba(12,43,61,0.25)]"></div>
        
        <!-- Chấm ngọc xanh băng pastel điểm xuyết đồng bộ thương hiệu GiaDụngPro -->
        <div class="w-2.5 h-1 rounded-full bg-[#B2D5E5] dark:bg-[#7eb5cc] shadow-sm"></div>
        <div class="w-1.5 h-1 rounded-full bg-[#B2D5E5]/60 dark:bg-[#7eb5cc]/60"></div>
        
        <!-- Vệt sáng mảnh lan tỏa tan biến dần sang bên phải -->
        <div class="grow max-w-xs sm:max-w-md h-[1.5px] rounded-full bg-gradient-to-r from-[#0284c7]/25 via-slate-300/30 dark:via-slate-700/30 to-transparent"></div>
    </div>
</div>
