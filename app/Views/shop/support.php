<main class="layout-container flex h-full grow flex-col">
            <div class="flex flex-1 justify-center py-5 sm:py-10">
                <div class="layout-content-container flex flex-col w-full max-w-3xl flex-1 px-4 sm:px-6 lg:px-8">
                    <!-- PageHeading -->
                    <div class="flex flex-wrap justify-between gap-3 p-4 text-center">
                        <div class="flex w-full flex-col items-center gap-3">
                            <p class="text-4xl lg:text-5xl font-black leading-tight tracking-[-0.033em]">Trung tâm hỗ trợ
                            </p>
                            <p
                                class="text-base font-normal leading-normal text-text-muted-light dark:text-text-muted-dark">
                                Tìm câu trả lời cho câu hỏi của bạn bên dưới.</p>
                        </div>
                    </div>
                    <!-- SearchBar -->
                    <div class="px-4 py-3 mt-4">
                        <label class="flex flex-col min-w-40 h-12 w-full">
                            <div class="flex w-full flex-1 items-stretch rounded-xl h-full">
                                <div
                                    class="flex items-center justify-center pl-4 rounded-l-xl border-r-0 bg-content-light dark:bg-content-dark text-text-muted-light dark:text-text-muted-dark">
                                    <span class="material-symbols-outlined text-2xl">search</span>
                                </div>
                                <input
                                    class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-r-xl text-text-light dark:text-text-dark focus:outline-0 focus:ring-2 focus:ring-primary/50 border-none bg-content-light dark:bg-content-dark h-full placeholder:text-text-muted-light placeholder:dark:text-text-muted-dark px-4 pl-2 text-base font-normal leading-normal"
                                    placeholder="Search for a question..." value="" />
                            </div>
                        </label>
                    </div>
                    <!-- Chips / FAQ Categories -->
                    <div class="flex gap-2 sm:gap-3 p-3 mt-4 overflow-x-auto">
                        <div
                            class="flex h-10 shrink-0 cursor-pointer items-center justify-center gap-x-2 rounded-lg bg-primary pl-4 pr-4">
                            <p class="text-sm font-medium leading-normal text-text-light">Tất cả</p>
                        </div>
                        <div
                            class="flex h-10 shrink-0 cursor-pointer items-center justify-center gap-x-2 rounded-lg bg-content-light dark:bg-content-dark hover:bg-primary/20 dark:hover:bg-primary/20 pl-4 pr-4">
                            <p class="text-sm font-medium leading-normal">Đã giao</p>
                        </div>
                        <div
                            class="flex h-10 shrink-0 cursor-pointer items-center justify-center gap-x-2 rounded-lg bg-content-light dark:bg-content-dark hover:bg-primary/20 dark:hover:bg-primary/20 pl-4 pr-4">
                            <p class="text-sm font-medium leading-normal">Trả hàng</p>
                        </div>
                        <div
                            class="flex h-10 shrink-0 cursor-pointer items-center justify-center gap-x-2 rounded-lg bg-content-light dark:bg-content-dark hover:bg-primary/20 dark:hover:bg-primary/20 pl-4 pr-4">
                            <p class="text-sm font-medium leading-normal">Đơn đặt hàng</p>
                        </div>
                        <div
                            class="flex h-10 shrink-0 cursor-pointer items-center justify-center gap-x-2 rounded-lg bg-content-light dark:bg-content-dark hover:bg-primary/20 dark:hover:bg-primary/20 pl-4 pr-4">
                            <p class="text-sm font-medium leading-normal">Hỗ trợ kỹ thuật</p>
                        </div>
                    </div>
                    <!-- SectionHeader -->
                    <h2 class="text-2xl font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-8">Câu hỏi thường gặp
                        </h2>
                    <!-- Accordion Items -->
                    <div class="flex flex-col gap-3 p-4">
                        <details class="group rounded-xl bg-content-light dark:bg-content-dark p-4 cursor-pointer">
                            <summary class="flex items-center justify-between list-none">
                                <span class="text-base font-medium">Làm thế nào để theo dõi đơn hàng của tôi?</span>
                                <span
                                    class="material-symbols-outlined transition-transform duration-300 group-open:rotate-45">add</span>
                            </summary>
                            <p class="mt-4 text-sm leading-relaxed text-text-muted-light dark:text-text-muted-dark">Once
                                your order has shipped, you will receive an email with a tracking number. You can use
                                this number on the carrier's website to track your package's journey to your doorstep.
                            </p>
                        </details>
                        <details class="group rounded-xl bg-content-light dark:bg-content-dark p-4 cursor-pointer">
                            <summary class="flex items-center justify-between list-none">
                                <span class="text-base font-medium">Chính sách hoàn trả của bạn là gì?</span>
                                <span
                                    class="material-symbols-outlined transition-transform duration-300 group-open:rotate-45">add</span>
                            </summary>
                            <p class="mt-4 text-sm leading-relaxed text-text-muted-light dark:text-text-muted-dark">We
                                offer a 30-day return policy for most items. The product must be in its original
                                packaging and in new condition. To start a return, please visit your account's order
                                history page.</p>
                        </details>
                        <details class="group rounded-xl bg-content-light dark:bg-content-dark p-4 cursor-pointer">
                            <summary class="flex items-center justify-between list-none">
                                <span class="text-base font-medium">Bạn có giao hàng quốc tế không?</span>
                                <span
                                    class="material-symbols-outlined transition-transform duration-300 group-open:rotate-45">add</span>
                            </summary>
                            <p class="mt-4 text-sm leading-relaxed text-text-muted-light dark:text-text-muted-dark">Yes,
                                we ship to over 100 countries worldwide. Shipping costs and delivery times vary by
                                destination. Please proceed to checkout to see the available shipping options for your
                                location.</p>
                        </details>
                        <details class="group rounded-xl bg-content-light dark:bg-content-dark p-4 cursor-pointer">
                            <summary class="flex items-center justify-between list-none">
                                <span class="text-base font-medium">Làm thế nào tôi có thể thay đổi hoặc hủy đơn hàng?</span>
                                <span
                                    class="material-symbols-outlined transition-transform duration-300 group-open:rotate-45">add</span>
                            </summary>
                            <p class="mt-4 text-sm leading-relaxed text-text-muted-light dark:text-text-muted-dark">If
                                you need to change or cancel your order, please contact us as soon as possible. We can't
                                guarantee changes once an order has been processed for shipping, but we will do our best
                                to accommodate your request.</p>
                        </details>
                        <details class="group rounded-xl bg-content-light dark:bg-content-dark p-4 cursor-pointer">
                            <summary class="flex items-center justify-between list-none">
                                <span class="text-base font-medium">Bạn chấp nhận những phương thức thanh toán nào?</span>
                                <span
                                    class="material-symbols-outlined transition-transform duration-300 group-open:rotate-45">add</span>
                            </summary>
                            <p class="mt-4 text-sm leading-relaxed text-text-muted-light dark:text-text-muted-dark">We
                                accept all major credit cards (Visa, MasterCard, American Express), as well as PayPal,
                                Apple Pay, and Google Pay for a secure and convenient checkout experience.</p>
                        </details>
                    </div>
                    <!-- Contact/Support Section -->
                    <div class="mt-12 mb-8 p-4">
                        <div
                            class="flex flex-col items-center gap-6 rounded-xl bg-content-light dark:bg-content-dark p-8 text-center">
                            <div class="flex flex-col gap-2">
                                <h3 class="text-2xl font-bold">Vẫn cần trợ giúp?</h3>
                                <p class="text-text-muted-light dark:text-text-muted-dark text-sm">Đội ngũ hỗ trợ của chúng tôi luôn sẵn sàng hỗ trợ bạn.</p>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
                                <button
                                    class="flex items-center justify-center gap-2 rounded-lg bg-primary px-6 py-3 text-sm font-bold text-text-light shadow-sm transition-transform hover:scale-105">
                                    <span class="material-symbols-outlined">email</span>
                                    <span>Liên hệ với chúng tôi</span>
                                </button>
                                <button
                                    class="flex items-center justify-center gap-2 rounded-lg bg-background-light dark:bg-background-dark border border-border-light dark:border-border-dark px-6 py-3 text-sm font-bold transition-colors hover:bg-border-light dark:hover:bg-border-dark">
                                    <span class="material-symbols-outlined">chat</span>
                                    <span>Bắt đầu trò chuyện trực tiếp</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>