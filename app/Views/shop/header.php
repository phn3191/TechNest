<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="referrer" content="no-referrer" />
    <title>TechNest - Your PC Component Hub</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#ffd400",
                        "background-light": "#f8f8f5",
                        "background-dark": "#23200f",
                        "neutral": "#f5f5f5"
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
    <script src="../js/addtocart.js"></script>
    <style>
        .material-symbols-outlined {
            font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 24
        }


    /* --- CẤU HÌNH MÀU SẮC (Đồng bộ logo TechNest) --- */
    :root {
        --tn-gold: #FFC107;       /* Màu vàng logo */
        --tn-gold-hover: #FFB300; /* Màu vàng đậm hơn khi hover */
        --tn-dark: #212529;       /* Màu đen của Menu */
        --tn-text-dark: #333;     /* Màu chữ chính */
        --tn-bg-light: #f8f9fa;   /* Màu nền khung chat */
        --tn-white: #ffffff;
    }

    /* 1. Nút Chat Nổi (Floating Button) */
    .chat-widget-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        background: var(--tn-gold); /* Màu vàng */
        color: var(--tn-dark);      /* Icon màu đen */
        border-radius: 50%;
        box-shadow: 0 8px 24px rgba(255, 193, 7, 0.4);
        cursor: pointer;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    .chat-widget-btn:hover { 
        transform: translateY(-5px) scale(1.05); 
        box-shadow: 0 12px 30px rgba(255, 193, 7, 0.6);
        background: var(--tn-gold-hover);
    }
    .chat-widget-btn svg { width: 30px; height: 30px; fill: currentColor; }

    /* 2. Khung Chat (Main Box) */
    .chat-box-container {
        position: fixed;
        bottom: 100px;
        right: 30px;
        width: 380px;
        height: 520px;
        background: var(--tn-white);
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        display: none;
        flex-direction: column;
        overflow: hidden;
        z-index: 10000;
        animation: slideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        border: 1px solid rgba(0,0,0,0.05);
    }

    /* Header: Màu đen + Chữ vàng (Sang trọng) */
    .chat-header {
        background: var(--tn-dark);
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: var(--tn-gold);
        border-bottom: 2px solid var(--tn-gold); /* Viền vàng điểm nhấn */
    }
    .chat-header img{
        width: 120px; height: 40px;
    }
    .header-title { 
        display: flex; align-items: center; gap: 12px; 
        font-weight: 700; font-size: 16px; letter-spacing: 0.5px;
        color: var(--tn-white); /* Tên TechNest màu trắng cho nổi */
    }
    .header-logo-icon {
        width: 32px; height: 32px;
        background: var(--tn-gold);
        color: var(--tn-dark);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 900; font-size: 18px;
    }
    .header-controls span { 
        cursor: pointer; opacity: 0.7; transition: 0.2s; margin-left: 15px; font-size: 18px; color: var(--tn-white);
    }
    .header-controls span:hover { opacity: 1; color: var(--tn-gold); }

    /* Body */
    .chat-body {
        flex: 1;
        padding: 20px;
        background-color: var(--tn-bg-light);
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 15px;
        scroll-behavior: smooth;
    }
    /* Custom Scrollbar */
    .chat-body::-webkit-scrollbar { width: 5px; }
    .chat-body::-webkit-scrollbar-thumb { background-color: #ccc; border-radius: 10px; }
    .chat-body::-webkit-scrollbar-track { background: transparent; }

    /* Tin nhắn */
    .message-wrapper { 
        display: flex; align-items: flex-end; gap: 10px; max-width: 85%; 
        animation: msgAppear 0.3s ease-out;
    }
    .message-wrapper.user { margin-left: auto; flex-direction: row-reverse; }
    
    .avatar {
        width: 32px; height: 32px; 
        border-radius: 50%; 
        display: flex; align-items: center; justify-content: center;
        font-size: 16px; flex-shrink: 0;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    /* Avatar Bot: Màu đen logo vàng */
    .bot .avatar { background-color: var(--tn-dark); color: var(--tn-gold); }
    /* Avatar User: Màu xám nhẹ */
    .user .avatar { background-color: #e9ecef; color: #555; }

    .msg-bubble {
        padding: 12px 16px;
        border-radius: 18px;
        font-size: 14px;
        line-height: 1.5;
        position: relative;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    /* Bubble Bot: Trắng sạch sẽ */
    .bot .msg-bubble { 
        background: var(--tn-white); 
        color: var(--tn-text-dark); 
        border-bottom-left-radius: 4px;
        border: 1px solid #eee;
    }
    
    /* Bubble User: Vàng (Thương hiệu) + Chữ Đen (Dễ đọc) */
    .user .msg-bubble { 
        background: var(--tn-gold); 
        color: var(--tn-dark); 
        font-weight: 500;
        border-bottom-right-radius: 4px;
    }

    /* Footer */
    .chat-footer {
        padding: 15px;
        background: var(--tn-white);
        border-top: 1px solid #eee;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .chat-footer input {
        flex: 1;
        padding: 12px 18px;
        border: 2px solid #f1f1f1;
        border-radius: 30px;
        outline: none;
        transition: 0.3s;
        background: #f9f9f9;
        font-size: 14px;
    }
    .chat-footer input:focus { 
        border-color: var(--tn-gold); 
        background: var(--tn-white); 
    }
    .send-btn {
        background: var(--tn-dark);
        color: var(--tn-gold);
        border: none; cursor: pointer;
        width: 42px; height: 42px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        transition: 0.2s;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .send-btn:hover { transform: scale(1.1); background: black; }
    
    @keyframes slideIn { from { opacity: 0; transform: translateY(30px) scale(0.9); } to { opacity: 1; transform: translateY(0) scale(1); } }
    @keyframes msgAppear { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes typing { 0% { opacity: 0.3; } 50% { opacity: 1; } 100% { opacity: 0.3; } }
    .typing-dots { display: inline-block; animation: typing 1.4s infinite; font-weight: bold; font-size: 24px; letter-spacing: 2px; color: var(--tn-gold); line-height: 10px;}
</style>

</head>
<?php


if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(isset($_SESSION['user'])) {
// 2. LẤY THÔNG TIN TỪ SESSION
$user = $_SESSION['user'];

// 3. XỬ LÝ AVATAR (Nếu không có ảnh thì dùng ảnh mặc định theo tên)
$user = $_SESSION['user'];
$dbAvatar = $user['avatar']; // Lấy chuỗi trong database ra

// --- LOGIC PHÂN LOẠI 3 TRƯỜNG HỢP ---

if (empty($dbAvatar)) {
    // TRƯỜNG HỢP 1: Không có ảnh -> Dùng ảnh tạo theo tên
    $finalAvatar = "https://ui-avatars.com/api/?name=" . urlencode($user['name']) . "&background=random&color=fff";

} elseif (strpos($dbAvatar, 'http') === 0) {
    // TRƯỜNG HỢP 2: Ảnh Google (Bắt đầu bằng chữ 'http') -> Dùng nguyên link
    $finalAvatar = $dbAvatar;

} else {
    // TRƯỜNG HỢP 3: Ảnh Upload (Chỉ có tên file) -> Nối thêm thư mục vào
    $finalAvatar = "upload/users/" . $dbAvatar;
}
}?>
<body class="font-display bg-background-light dark:bg-background-dark text-[#1A1A1A] dark:text-neutral">
    <!-- Wrapper -->
    <div class="relative flex min-h-screen w-full flex-col group/design-root overflow-x-hidden">
        <div class="layout-container flex h-full grow flex-col">
            <!-- Header & Navigation -->
            <header class="sticky top-0 z-50 flex items-center justify-center whitespace-nowrap border-b border-solid border-neutral bg-white/80 backdrop-blur-sm dark:bg-background-dark/80 dark:border-white/10 px-4 sm:px-8 lg:px-10">
    <div class="flex items-center justify-between w-full max-w-7xl py-3">
        
        <div class="flex items-center gap-8">
            <div class="flex items-center gap-3 text-[#181710] dark:text-white justify-center">
                <div class="w-[160px] text-primary justify-center flex items-center h-12">
                 <a href="?page=home">
                     <img src="upload/1.png"></img>
                 </a href="?page=home">
                </div>
              
            </div>
            <nav class="hidden lg:flex items-center gap-9">
                <a class="text-[#181710] dark:text-neutral text-sm font-medium leading-normal hover:text-primary dark:hover:text-primary" href="?page=category">Sản Phẩm</a>
                <a class="text-[#181710] dark:text-neutral text-sm font-medium leading-normal hover:text-primary dark:hover:text-primary" href="?page=newsList">Tin Tức</a>
                <a class="text-[#181710] dark:text-neutral text-sm font-medium leading-normal hover:text-primary dark:hover:text-primary" href="?page=About">Giới thiệu</a>
                <a class="text-[#181710] dark:text-neutral text-sm font-medium leading-normal hover:text-primary dark:hover:text-primary" href="?page=policy">Chính sách</a>
                <a class="text-[#181710] dark:text-neutral text-sm font-medium leading-normal hover:text-primary dark:hover:text-primary" href="?page=support">Hỗ trợ</a>
                <a class="text-[#181710] dark:text-neutral text-sm font-medium leading-normal hover:text-primary dark:hover:text-primary" href="?page=contact">Liên hệ</a>
            </nav>
        </div>

        <div class="flex flex-1 justify-end items-center gap-2 sm:gap-4">
            <form action="index.php" method="GET" class="hidden sm:flex flex-col min-w-40 !h-10 max-w-64">
                <input type="hidden" name="page" value="search">
                <div class="flex w-full flex-1 items-stretch rounded-lg h-full">
                    <div class="text-[#8d855e] flex border-none bg-neutral dark:bg-white/10 items-center justify-center pl-3 rounded-l-lg border-r-0">
                        <span class="material-symbols-outlined text-xl">search</span>
                    </div>
                    <input name="keyword" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#181710] dark:text-neutral focus:outline-0 focus:ring-0 border-none bg-neutral dark:bg-white/10 h-full placeholder:text-[#8d855e] px-4 rounded-l-none border-l-0 pl-2 text-sm font-normal leading-normal" placeholder="Tìm linh kiện..." value="" />
                </div>
            </form>

            <div class="flex gap-2 items-center">
                <?php
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                
                // Lấy thông tin user từ Session
                $user = $_SESSION['user'] ?? null;
                $isLoggedIn = !empty($user);
                
                // Link chuyển hướng: Nếu đã login -> Profile, chưa -> Login
                $userLink = $isLoggedIn ? 'index.php?page=userprofile' : '?page=login';
                ?>

                <a href="<?= $userLink ?>" class="flex items-center justify-center cursor-pointer rounded-full overflow-hidden h-10 w-10 bg-neutral dark:bg-white/10 hover:ring-2 hover:ring-primary transition-all" title="<?= $isLoggedIn ? htmlspecialchars($user['name']) : 'Đăng nhập' ?>">
                    <?php if ($isLoggedIn && !empty($user['avatar'])): ?>
                        <img src="<?= htmlspecialchars($dbAvatar) ?>" 
                             alt="User Avatar" 
                             class="w-full h-full object-cover">
                    <?php elseif ($isLoggedIn): ?>
                        <span class="text-sm font-bold text-[#181710] dark:text-neutral">
                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                        </span>
                    <?php else: ?>
                        <span class="material-symbols-outlined text-xl text-[#181710] dark:text-neutral">person</span>
                    <?php endif; ?>
                </a>

                <button class="flex max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 bg-neutral dark:bg-white/10 text-[#181710] dark:text-neutral gap-2 text-sm font-bold leading-normal tracking-[0.015em] min-w-0 px-2.5">
                    <a href="?page=cart" class="relative flex items-center">
                        <span class="material-symbols-outlined text-xl">shopping_cart</span>
                        <?php
                            $cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
                            $cssClass = ($cartCount > 0) ? 'block' : 'hidden';
                        ?>
                        <span id="cart-count" class="absolute -top-2 -right-3 bg-red-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full <?= $cssClass ?>">
                            <?= $cartCount ?>
                        </span>
                    </a>
                </button>
            </div>
        </div>
    </div>
</header>
