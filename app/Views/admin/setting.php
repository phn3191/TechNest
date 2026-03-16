<main class="flex-1 p-6 lg:p-10">
        <div class="mx-auto max-w-4xl">
          <!-- Breadcrumbs -->
          <div class="flex flex-wrap gap-2 pb-4">
            <a class="text-[#8c845f] dark:text-gray-400 text-sm font-medium leading-normal" href="#">Admin</a>
            <span class="text-[#8c845f] dark:text-gray-400 text-sm font-medium leading-normal">/</span>
            <span class="text-[#181711] dark:text-white text-sm font-medium leading-normal">Settings</span>
          </div>
          <!-- PageHeading -->
          <div class="flex flex-wrap justify-between gap-3 pb-8">
            <div class="flex min-w-72 flex-col gap-2">
              <h1 class="text-[#181711] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">Cài đặt quản trị viên</h1>
              <p class="text-[#8c845f] dark:text-gray-400 text-base font-normal leading-normal">Cấu hình các tùy chọn và tùy chọn trên toàn trang web cho TechNest.</p>
            </div>
          </div>
          <!-- Settings Sections -->
          <div class="flex flex-col gap-8">
            <!-- General Settings Section -->
            <div class="w-full rounded-xl border border-[#e6e4db] dark:border-white/10 bg-white dark:bg-black/10 p-6">
              <h2 class="text-[#181711] dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] pb-5">
              Cài đặt trang web chung</h2>
              <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <label class="flex flex-col w-full">
                  <p class="text-[#181711] dark:text-white text-base font-medium leading-normal pb-2">Tên cửa hàng</p>
                  <input
                    class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#181711] dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-[#e6e4db] dark:border-white/20 bg-transparent dark:bg-transparent h-12 placeholder:text-[#8c845f] dark:placeholder:text-gray-500 p-3 text-base font-normal leading-normal"
                    placeholder="Nhập tên của hàng" value="TechNest" />
                </label>
                <label class="flex flex-col w-full">
                  <p class="text-[#181711] dark:text-white text-base font-medium leading-normal pb-2">URL của cửa hàng</p>
                  <input
                    class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#181711] dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-[#e6e4db] dark:border-white/20 bg-transparent dark:bg-transparent h-12 placeholder:text-[#8c845f] dark:placeholder:text-gray-500 p-3 text-base font-normal leading-normal"
                    placeholder="https://example.com" value="https://technest.com" />
                </label>
              </div>
              <div class="mt-6 flex items-center justify-between">
                <div>
                  <p class="text-[#181711] dark:text-white text-base font-medium leading-normal">Chế độ bảo hành</p>
                  <p class="text-sm text-[#8c845f] dark:text-gray-400">Tạm thời đóng cửa hàng của bạn</p>
                </div>
                <label class="relative inline-flex cursor-pointer items-center">
                  <input class="peer sr-only" type="checkbox" value="" />
                  <div
                    class="peer h-6 w-11 rounded-full bg-[#e6e4db] dark:bg-white/20 after:absolute after:start-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 dark:after:border-gray-600 after:bg-white after:transition-all after:content-[''] peer-checked:bg-primary peer-checked:after:translate-x-full peer-checked:after:border-white peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-primary/50">
                  </div>
                </label>
              </div>
            </div>
            <!-- Appearance Section -->
            <div class="w-full rounded-xl border border-[#e6e4db] dark:border-white/10 bg-white dark:bg-black/10 p-6">
              <h2 class="text-[#181711] dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] pb-5">
               Giao diện</h2>
              <div class="flex items-center gap-6">
                <img class="h-16 w-16 object-contain rounded-lg bg-gray-100 p-2" data-alt="TechNest current store logo"
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuBuSfjLm0exejlTQi7l_jf2trdM5fRdbwwaKr8PtLpZeS5Fzg5QjvHB8q_73bqSZLgfR5zKZCH9YDqtgi121uaFh4U6t4Cq4cAaV8NpHA8YRFjH8waWM3jR7EhvQURU6jCOgQbsgzriFv06d4QRvx8JR3bMMWhgFdSutlvgBXHZqnELH1_ilhXMhS8u6J52j5nuz-UMA7ivcTJtKOXydCmBXHE8P_MY9uhBtNX6zsmaWOWp-R2EfPwMPEPeoFzyO1zOjXg7VA4uzoI" />
                <div>
                  <p class="text-[#181711] dark:text-white text-base font-medium leading-normal pb-1">Logo cửa hàng</p>
                  <p class="text-sm text-[#8c845f] dark:text-gray-400 pb-2">Tên lên logo của hàng của bạn (PNG, JPG,
                    SVG).</p>
                  <button
                    class="flex items-center justify-center rounded-lg border border-[#e6e4db] dark:border-white/20 bg-transparent px-4 py-2 text-sm font-medium text-[#181711] dark:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-colors">Thay đổi logo</button>
                </div>
              </div>
            </div>
            <!-- Payment Gateways Section -->
            <div class="w-full rounded-xl border border-[#e6e4db] dark:border-white/10 bg-white dark:bg-black/10 p-6">
              <h2 class="text-[#181711] dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] pb-5">
                Cổng thanh toán</h2>
              <div class="space-y-6">
                <div class="flex items-start justify-between">
                  <div>
                    <p class="text-[#181711] dark:text-white text-base font-medium leading-normal">Stripe</p>
                    <p class="text-sm text-[#8c845f] dark:text-gray-400">Chấp nhận thanh toán qua Stripe.</p>
                  </div>
                  <label class="relative inline-flex cursor-pointer items-center">
                    <input checked="" class="peer sr-only" type="checkbox" value="" />
                    <div
                      class="peer h-6 w-11 rounded-full bg-[#e6e4db] dark:bg-white/20 after:absolute after:start-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 dark:after:border-gray-600 after:bg-white after:transition-all after:content-[''] peer-checked:bg-primary peer-checked:after:translate-x-full peer-checked:after:border-white peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-primary/50">
                    </div>
                  </label>
                </div>
                <div class="flex items-start justify-between">
                  <div>
                    <p class="text-[#181711] dark:text-white text-base font-medium leading-normal">PayPal</p>
                    <p class="text-sm text-[#8c845f] dark:text-gray-400">chấp nhận thanh toán qua PayPal.</p>
                  </div>
                  <label class="relative inline-flex cursor-pointer items-center">
                    <input checked="" class="peer sr-only" type="checkbox" value="" />
                    <div
                      class="peer h-6 w-11 rounded-full bg-[#e6e4db] dark:bg-white/20 after:absolute after:start-[2px] after:top-[2px] after:h-5 after:w-5 after:rounded-full after:border after:border-gray-300 dark:after:border-gray-600 after:bg-white after:transition-all after:content-[''] peer-checked:bg-primary peer-checked:after:translate-x-full peer-checked:after:border-white peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-primary/50">
                    </div>
                  </label>
                </div>
              </div>
            </div>
            <!-- Contact Information Section -->
            <div class="w-full rounded-xl border border-[#e6e4db] dark:border-white/10 bg-white dark:bg-black/10 p-6">
              <h2 class="text-[#181711] dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] pb-5">
                Thông tin liên hệ</h2>
              <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <label class="flex flex-col w-full">
                  <p class="text-[#181711] dark:text-white text-base font-medium leading-normal pb-2">Email</p>
                  <input
                    class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#181711] dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-[#e6e4db] dark:border-white/20 bg-transparent dark:bg-transparent h-12 placeholder:text-[#8c845f] dark:placeholder:text-gray-500 p-3 text-base font-normal leading-normal"
                    placeholder="your@email.com" value="support@technest.com" />
                </label>
                <label class="flex flex-col w-full">
                  <p class="text-[#181711] dark:text-white text-base font-medium leading-normal pb-2">Số điện thoại</p>
                  <input
                    class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-[#181711] dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-[#e6e4db] dark:border-white/20 bg-transparent dark:bg-transparent h-12 placeholder:text-[#8c845f] dark:placeholder:text-gray-500 p-3 text-base font-normal leading-normal"
                    placeholder="(555) 555-5555" value="(123) 456-7890" />
                </label>
                <label class="flex flex-col w-full md:col-span-2">
                  <p class="text-[#181711] dark:text-white text-base font-medium leading-normal pb-2">Địa chỉ
                  </p>
                  <textarea
                    class="form-textarea flex w-full min-w-0 flex-1 resize-y overflow-hidden rounded-lg text-[#181711] dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-[#e6e4db] dark:border-white/20 bg-transparent dark:bg-transparent min-h-24 placeholder:text-[#8c845f] dark:placeholder:text-gray-500 p-3 text-base font-normal leading-normal"
                    placeholder="123 Tech Lane, Silicon Valley, CA">1 Lê Duẩn, phường Bến Nghé, TPHCM</textarea>
                </label>
              </div>
            </div>
          </div>
          <!-- Action Bar -->
          <div
            class="sticky bottom-0 mt-8 flex justify-end gap-3 border-t border-[#e6e4db] dark:border-white/10 bg-background-light dark:bg-background-dark py-4">
            <button
              class="flex items-center justify-center rounded-lg bg-transparent px-6 py-3 text-base font-semibold text-[#181711] dark:text-white hover:bg-black/5 dark:hover:bg-white/5 transition-colors">Loại bỏ</button>
            <button
              class="flex items-center justify-center rounded-lg bg-primary px-6 py-3 text-base font-semibold text-black hover:bg-primary/90 transition-colors">Lưu thay đổi</button>
          </div>
        </div>
      </main>