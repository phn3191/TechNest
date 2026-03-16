<body class="bg-background-light dark:bg-background-dark font-display text-[#1E1E1E] dark:text-white">
<div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden" style='font-family: Inter, "Noto Sans", sans-serif;'>
<div class="layout-container flex h-full grow flex-col">
<div class="px-4 flex flex-1 justify-center py-10 sm:py-20">
<div class="layout-content-container flex flex-col w-full max-w-md flex-1">
<!-- Page Heading -->
<div class="flex flex-wrap justify-between gap-3 p-4 text-center">
<p class="text-[#181711] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em] w-full">Đổi mật khẩu</p>
</div>
<!-- Success Alert -->
<div class="flex items-center gap-4 p-4 mb-6 bg-green-100 dark:bg-green-900/40 border border-green-200 dark:border-green-800 rounded-lg">
<span class="material-symbols-outlined text-green-600 dark:text-green-400">check_circle</span>
<p class="text-green-800 dark:text-green-300 text-base font-medium">Đổi mật khẩu thành công!</p>
</div>
<!-- Form Container -->
<div class="flex flex-col gap-4">
<!-- Current Password TextField -->
<div class="flex w-full flex-col px-4 py-3">
<label class="flex flex-col flex-1">
<p class="text-[#181711] dark:text-gray-200 text-base font-medium leading-normal pb-2">Mật khẩu hiện tại</p>
<div class="flex w-full flex-1 items-stretch rounded-lg group">
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#181711] focus:outline-0 focus:ring-2 focus:ring-primary/50 dark:focus:ring-primary/50 border border-[#e6e4db] dark:border-gray-600 bg-white dark:bg-background-dark dark:text-white h-14 placeholder:text-[#8c845f] p-[15px] rounded-r-none border-r-0 pr-2 text-base font-normal leading-normal" placeholder="Nhập mật khẩu hiện tại của bạn" type="password" value="************"/>
<div class="text-[#8c845f] flex border border-[#e6e4db] dark:border-gray-600 bg-white dark:bg-background-dark items-center justify-center pr-[15px] rounded-r-lg border-l-0 group-focus-within:ring-2 group-focus-within:ring-primary/50 group-focus-within:border-primary/50 cursor-pointer">
<span class="material-symbols-outlined">visibility</span>
</div>
</div>
</label>
</div>
<!-- New Password TextField -->
<div class="flex w-full flex-col px-4 py-3">
<label class="flex flex-col flex-1">
<p class="text-[#181711] dark:text-gray-200 text-base font-medium leading-normal pb-2">Mật khẩu mới</p>
<div class="flex w-full flex-1 items-stretch rounded-lg group">
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#181711] focus:outline-0 focus:ring-2 focus:ring-primary/50 dark:focus:ring-primary/50 border border-[#e6e4db] dark:border-gray-600 bg-white dark:bg-background-dark dark:text-white h-14 placeholder:text-[#8c845f] p-[15px] rounded-r-none border-r-0 pr-2 text-base font-normal leading-normal" placeholder="Nhập mật khẩu mới" type="password" value=""/>
<div class="text-[#8c845f] flex border border-[#e6e4db] dark:border-gray-600 bg-white dark:bg-background-dark items-center justify-center pr-[15px] rounded-r-lg border-l-0 group-focus-within:ring-2 group-focus-within:ring-primary/50 group-focus-within:border-primary/50 cursor-pointer">
<span class="material-symbols-outlined">visibility_off</span>
</div>
</div>
</label>
<!-- Meta Text for password requirements -->
<p class="text-[#8c845f] dark:text-gray-400 text-sm font-normal leading-normal pt-2">Tối thiểu 8 ký tự, bao gồm chữ hoa, chữ thường, số và ký tự đặc biệt.</p>
</div>
<!-- Confirm Password TextField -->
<div class="flex w-full flex-col px-4 py-3">
<label class="flex flex-col flex-1">
<p class="text-[#181711] dark:text-gray-200 text-base font-medium leading-normal pb-2">Xác nhận mật khẩu</p>
<div class="flex w-full flex-1 items-stretch rounded-lg group">
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#181711] focus:outline-0 focus:ring-2 focus:ring-primary/50 dark:focus:ring-primary/50 border border-[#e6e4db] dark:border-gray-600 bg-white dark:bg-background-dark dark:text-white h-14 placeholder:text-[#8c845f] p-[15px] rounded-r-none border-r-0 pr-2 text-base font-normal leading-normal" placeholder="Nhập lại mật khẩu mới" type="password" value=""/>
<div class="text-[#8c845f] flex border border-[#e6e4db] dark:border-gray-600 bg-white dark:bg-background-dark items-center justify-center pr-[15px] rounded-r-lg border-l-0 group-focus-within:ring-2 group-focus-within:ring-primary/50 group-focus-within:border-primary/50 cursor-pointer">
<span class="material-symbols-outlined">visibility_off</span>
</div>
</div>
</label>
</div>
<!-- Error Message Example -->
<div class="flex items-center gap-2 px-4 text-red-600 dark:text-red-400">
<span class="material-symbols-outlined text-base">error</span>
<p class="text-sm font-medium">Mật khẩu xác nhận không khớp.</p>
</div>
<!-- Action Button -->
<div class="flex w-full px-4 py-3 mt-4">
<button class="flex w-full items-center justify-center rounded-lg bg-primary h-14 text-center text-base font-bold text-black hover:bg-yellow-400 transition-colors focus:outline-none focus:ring-2 focus:ring-primary/80 dark:focus:ring-primary/80 focus:ring-offset-2 dark:focus:ring-offset-background-dark">
                                Đổi mật khẩu
                            </button>
</div>
</div>
</div>
</div>
</div>
</div>
</body>