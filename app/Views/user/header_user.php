<!DOCTYPE html>

<html class="light" lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>TechNest - My Profile</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&amp;display=swap"
    rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#f2cc0d",
            "background-light": "#f8f8f5",
            "background-dark": "#221f10",
          },
          fontFamily: {
            "display": ["Inter", "sans-serif"]
          },
          borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
        },
      },
    }
  </script>
  <style>
    .material-symbols-outlined {
      font-variation-settings:
        'FILL' 0,
        'wght' 400,
        'GRAD' 0,
        'opsz' 24
    }
  </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-[#212529] dark:text-gray-200">
  <div class="relative flex min-h-screen w-full flex-col group/design-root overflow-x-hidden">
    <div class="flex flex-grow">
      <!-- SideNavBar -->
      <aside
        class="flex-shrink-0 w-64 bg-white dark:bg-black/10 p-4 border-r border-[#E0E0E0] dark:border-gray-700 flex flex-col justify-between">
        <div>
          <div class="flex items-center gap-3 mb-6 p-2">
            <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" data-alt="User avatar"
              style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuAQZCq0CQ57Xtt9WCG6n4u8JWzWAZ4stPAicb4DozVODz_KKXpiXfijMPvSxZW8m6UOARtyWvGeqISGZ5D4qnX1fNgLI8n_8KkzEE3PyDkKfCYME_TWcj4XBQ37yCnnmXvE7q8QlhS-dMnp3b0YrM7PEEVLp554M1YSZwaNC5fAIFMiQ9_cga8RPFhg4zTchhbFYOR1ZyTtpcumAH6mtnhLByvGnHkX34WjwcR1vLf28o12GyQMpKK_Aai2s-cuO5IjJWy-QYEsrSg");'>
            </div>
            <div class="flex flex-col">
              <h1 class="text-[#212529] dark:text-white text-base font-medium leading-normal">Phạm Hải Nam</h1>
              <p class="text-[#6c757d] dark:text-gray-400 text-sm font-normal leading-normal">phamhainam@email.com</p>
            </div>
          </div>
          <nav class="flex flex-col gap-2">
            <a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/20 dark:bg-primary/30" href="#">
              <span class="material-symbols-outlined text-[#212529] dark:text-primary">person</span>
              <p class="text-[#212529] dark:text-white text-sm font-medium leading-normal">Hồ sơ</p>
            </a>
            <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-white/10" href="#">
              <span class="material-symbols-outlined text-[#212529] dark:text-gray-300">receipt_long</span>
              <p class="text-[#212529] dark:text-gray-300 text-sm font-medium leading-normal">Đơn hàng</p>
            </a>
            <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-white/10" href="#">
              <span class="material-symbols-outlined text-[#212529] dark:text-gray-300">settings</span>
              <p class="text-[#212529] dark:text-gray-300 text-sm font-medium leading-normal">Cài đặt</p>
            </a>
          </nav>
        </div>
        <div class="flex flex-col gap-1">
          <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-white/10" href="#">
            <span class="material-symbols-outlined text-[#212529] dark:text-gray-300">logout</span>
            <p class="text-[#212529] dark:text-gray-300 text-sm font-medium leading-normal">Đăng xuất</p>
          </a>
        </div>
      </aside>