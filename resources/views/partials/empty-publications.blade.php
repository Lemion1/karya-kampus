<div class="col-span-full">
    <x-empty-state
        title="Belum ada publikasi terbit"
        description="Catatan kuliah, modul praktikum, dan karya mahasiswa yang diterbitkan akan muncul di sini."
        :action-href="auth()->check() ? route('publications.create') : route('register')"
        :action-label="auth()->check() ? 'Unggah Karya Pertama' : 'Gabung & Berkontribusi'" />
</div>
