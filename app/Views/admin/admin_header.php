<!DOCTYPE html>

<html class="light" lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <meta name="referrer" content="no-referrer" />
  <title>TechNest Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&amp;display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#f9d006",
            "background-light": "#f8f8f5",
            "background-dark": "#231f0f",
          },
          fontFamily: {
            "display": ["Inter", "sans-serif"]
          },
          borderRadius: {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
        },
      },
    }
  </script>
  <style>
    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
  </style>
</head>

<body class="font-display bg-background-light dark:bg-background-dark">
  <div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden">
    <div class="flex min-h-screen">
      <!-- SideNavBar -->
 <aside class="w-64 flex-shrink-0 bg-white dark:bg-[#1a1a1a] p-4 flex flex-col justify-between border-r border-[#e6e4db] dark:border-[#3a3a3a]">
    <div class="flex flex-col gap-8">
        <div class="flex items-center gap-2 px-2">
            <span class="material-symbols-outlined text-primary text-3xl">hub</span>
            <h1 class="text-[#181711] dark:text-white text-xl font-bold">TechNest</h1>
        </div>
        <div class="flex flex-col gap-4">
            <div class="flex flex-col gap-2">
                <a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 dark:bg-primary/30" href="?page=dashboard">
                    <span class="material-symbols-outlined text-[#181711] dark:text-white" style="font-variation-settings: 'FILL' 1;">dashboard</span>
                    <p class="text-[#181711] dark:text-white text-sm font-bold leading-normal">Tổng quan</p>
                </a>

                <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-black/5 dark:hover:bg-white/5" href="?page=quanlydanhmuc">
                    <span class="material-symbols-outlined">shopping_cart</span>
                    <p class="text-sm font-medium">Quản lý danh mục</p>
                </a>

                <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-black/5 dark:hover:bg-white/5" href="?page=quanlyproduct">
                    <span class="material-symbols-outlined text-[#181711] dark:text-gray-300">inventory_2</span>
                    <p class="text-[#181711] dark:text-gray-300 text-sm font-medium leading-normal">Sản phẩm</p>
                </a>

                <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-black/5 dark:hover:bg-white/5" href="?page=order">
                    <span class="material-symbols-outlined text-[#181711] dark:text-gray-300">receipt_long</span>
                    <p class="text-[#181711] dark:text-gray-300 text-sm font-medium leading-normal">Đơn hàng</p>
                </a>
  <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-black/5 dark:hover:bg-white/5" href="?page=bloglist">
                <span class="material-symbols-outlined">reviews</span>
                <p class="text-sm leading-normal">Bài viết</p>
              </a>

                <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-black/5 dark:hover:bg-white/5" href="?page=quanlyuser">
                    <span class="material-symbols-outlined text-[#181711] dark:text-gray-300">group</span>
                    <p class="text-[#181711] dark:text-gray-300 text-sm font-medium leading-normal">Người dùng</p>
                </a>

                <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-black/5 dark:hover:bg-white/5" href="?page=quanlyreview">
                    <span class="material-symbols-outlined text-[#181711] dark:text-gray-300">rate_review</span>
                    <p class="text-[#181711] dark:text-gray-300 text-sm font-medium leading-normal">Đánh giá</p>
                </a>

                <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-black/5 dark:hover:bg-white/5" href="?page=setting">
                    <span class="material-symbols-outlined text-[#181711] dark:text-gray-300">settings</span>
                    <p class="text-[#181711] dark:text-gray-300 text-sm font-medium leading-normal">Cài đặt</p>
                </a>
            </div>
        </div>
    </div>
    
    <div class="flex flex-col gap-1">
        <div class="flex items-center gap-3 p-3">
            <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="User avatar image" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAAVKaLejFr3ytF5SZ-elxcP93Vls8aDO2gWpZ1Ao_JhKMl5rG4XLTWoqPtAsG0cwbHabdiYzTz08mKObzvhZ8BiAz0UntJnKsPbjfgfZiWHrs4VMJCEqtvrYFdWOy6yKI2XPdaDrvnkw9lkUqp8rQN4M4DAhntweq5EgGYUeLfDng1WTBXQCXXnzK08j7u_ZMJOusGZRK4avAqtkdn0VDrko8aiiR7ZJeFEBl0i7iq-IuKC24MvengTwGpL_JwkESxLzazp2m6XJg");'></div>
            <div class="flex flex-col">
                <h1 class="text-[#181711] dark:text-white text-base font-medium leading-normal">Hải Nam</h1>
                <p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Người quản lý</p>
            </div>
        </div>
        <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-black/5 dark:hover:bg-white/5" href="#">
            <span class="material-symbols-outlined text-[#181711] dark:text-gray-300">logout</span>
            <p class="text-[#181711] dark:text-gray-300 text-sm font-medium leading-normal">Đăng xuất</p>
        </a>
    </div>
</aside>