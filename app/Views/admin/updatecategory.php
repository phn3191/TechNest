<?php
// Kiểm tra xem $dm_edit có dữ liệu không. Giả sử $dm_edit là mảng chứa 1 record.
if(isset($id)) {
    $name =$this->danhmuc->getid($id);
} else {
    $name = '';
}
?>

<body class="bg-background-light dark:bg-background-dark font-display">
<div class="relative flex min-h-screen w-full flex-col items-center justify-center bg-gray-900/40 p-4" style='font-family: Inter, "Noto Sans", sans-serif;'>

<div class="relative flex w-full max-w-2xl flex-col rounded-lg bg-white shadow-lg">

    <div class="flex items-center justify-between gap-3 border-b border-[#e6e4db] p-6">
        <p class="text-2xl font-bold leading-tight tracking-tight text-[#181711]">Sửa danh mục</p>
        <button class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full text-[#8c845f] hover:bg-gray-100">
            <span class="material-symbols-outlined text-2xl">close</span>
        </button>
    </div>

    <form method="POST" enctype="multipart/form-data" class="flex flex-col gap-4 p-6">

        <input type="hidden" name="catid" value="">

        <form method="POST" enctype="multipart/form-data" class="flex flex-col gap-4 p-6">

        <input type="hidden" name="catid" value="">
        <label class="flex flex-col">
            <p class="pb-2 text-base font-medium text-[#181711]">Tên danh mục</p>
            <input
                name="catname"
                class="form-input h-14 w-full rounded-lg border border-[#e6e4db] p-[15px] text-base text-[#181711] placeholder:text-[#8c845f]
                focus:border-[#f9d006] focus:ring-2 focus:ring-[#f9d006]/50"
                placeholder="Nhập tên danh mục"
                required
                value="<?=$name[0]['name']?>"
                />
        </label>

        <div class="flex flex-col">
            <p class="pt-2 text-sm text-[#8c845f]">Chọn tệp mới bên dưới để thay thế hình ảnh trên.</p>
        </div>

        <label class="flex flex-col">
            <input
                type="file"
                name="catimage"
                class="block w-full rounded-lg border border-[#e6e4db] p-2 text-[#181711]"
                accept="image/*"
            >
        </label>

        <div class="flex flex-wrap justify-end gap-3 border-t border-[#e6e4db] pt-6">
            <button type="button"
                class="h-10 min-w-[84px] rounded-lg border border-gray-300 bg-white px-4 text-sm font-bold text-[#181711] hover:bg-gray-50">
                Huỷ
            </button>

            <input
                type="submit"
                name="editcat"
                value="Cập nhật"
                class="h-10 min-w-[84px] cursor-pointer rounded-lg bg-primary px-4 text-sm font-bold text-[#181711] hover:brightness-95"
            >
        </div>

    </form>
</div>

</div>
</body>