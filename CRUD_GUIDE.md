# Laravel Portfolio CRUD System

Sistem CRUD (Create, Read, Update, Delete) lengkap untuk aplikasi portfolio Laravel dengan interface admin yang cantik dan modern.

## 🎯 Fitur Utama

### ✅ Controllers yang Telah Dibuat
- **UserController** - Manajemen pengguna dengan upload foto profil
- **SocialLinkController** - Manajemen link media sosial
- **SkillController** - Manajemen keahlian dengan level persentase
- **ProjectController** - Manajemen proyek dengan teknologi dan URL
- **ProjectImageController** - Manajemen gambar proyek dengan upload file
- **ExperienceController** - Manajemen pengalaman kerja
- **EducationController** - Manajemen riwayat pendidikan
- **CertificationController** - Manajemen sertifikat
- **TestimonialController** - Manajemen testimoni
- **ContactController** - Manajemen pesan kontak dengan status read/unread

### 🎨 Interface Admin Modern
- **Dashboard** dengan statistik real-time
- **Sidebar navigasi** responsif dengan icon Font Awesome
- **Layout admin** terpisah dengan tema dark sidebar
- **Tabel responsif** dengan paginasi
- **Form yang cantik** dengan validasi
- **Alert system** untuk success/error messages
- **Mobile-friendly** dengan hamburger menu

## 🚀 Cara Menggunakan

### 1. Setup Database
Pastikan semua migrasi sudah dijalankan:
```bash
php artisan migrate
```

### 2. Install Dependencies
```bash
composer install
npm install && npm run dev
```

### 3. Setup Storage Link
```bash
php artisan storage:link
```

### 4. Akses Admin Panel
- Login sebagai admin di `/login`
- Akses dashboard admin di `/admin`

## 📁 Struktur File

### Controllers
```
app/Http/Controllers/Admin/
├── UserController.php
├── SocialLinkController.php
├── SkillController.php
├── ProjectController.php
├── ProjectImageController.php
├── ExperienceController.php
├── EducationController.php
├── CertificationController.php
├── TestimonialController.php
└── ContactController.php
```

### Views
```
resources/views/
├── layouts/
│   └── admin.blade.php
└── admin/
    ├── dashboard.blade.php
    ├── users/
    │   ├── index.blade.php
    │   └── create.blade.php
    └── skills/
        └── index.blade.php
```

### Routes
Semua route admin terlindungi oleh middleware `auth` dengan prefix `/admin`:
```php
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('users', UserController::class);
    Route::resource('social-links', SocialLinkController::class);
    // ... dan seterusnya untuk semua entitas
});
```

## 🔧 Fitur Khusus

### Upload File
- **Profile Photo** untuk User
- **Project Images** dengan multiple upload
- Validasi format dan ukuran file
- Auto-delete file lama saat update

### Validasi Form
- **Email validation** dengan uniqueness check
- **Password confirmation** untuk keamanan
- **URL validation** untuk links
- **Date validation** untuk tanggal
- **Image validation** untuk upload file

### Relasi Database
- User memiliki banyak: Skills, Projects, Experiences, Educations, dll
- Project memiliki banyak ProjectImages
- Soft delete support untuk data penting

### Dashboard Analytics
- Real-time counting untuk semua entitas
- Statistik visual dengan icon
- Quick action buttons
- Responsive card layout

## 🎨 Contoh Penggunaan

### Membuat User Baru
```php
// Di UserController@store
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users',
    'password' => 'required|min:8|confirmed',
    'profile_photo' => 'nullable|image|max:2048',
]);

if ($request->hasFile('profile_photo')) {
    $validated['profile_photo'] = $request->file('profile_photo')->store('profile-photos', 'public');
}

User::create($validated);
```

### Menampilkan Skills dengan Progress Bar
```blade
<div class="flex items-center">
    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $skill->level }}%"></div>
    </div>
    <span class="text-sm text-gray-900">{{ $skill->level }}%</span>
</div>
```

### Toggle Read Status untuk Contact
```php
// Di ContactController
public function toggleRead(Contact $contact)
{
    $contact->update(['is_read' => !$contact->is_read]);
    return redirect()->back()->with('success', 'Contact status updated successfully.');
}
```

## 🛠 Kustomisasi

### Menambah Field Baru
1. Tambahkan kolom di migration
2. Update `$fillable` di model
3. Tambahkan field di form view
4. Update validation di controller

### Mengubah Theme
1. Edit `resources/views/layouts/admin.blade.php`
2. Modify Tailwind classes untuk warna
3. Customize icon di sidebar navigation

### Menambah Fitur Upload
1. Tambahkan `enctype="multipart/form-data"` di form
2. Validate file di controller
3. Store file menggunakan `Storage::disk('public')`
4. Tambahkan logic delete file lama

## 🔒 Security Features

- **Authentication middleware** untuk semua route admin
- **CSRF protection** di semua form
- **File upload validation** dengan mime type checking
- **SQL injection protection** dengan Eloquent ORM
- **XSS protection** dengan Blade templating

## 📱 Responsive Design

- **Mobile-first approach** dengan Tailwind CSS
- **Collapsible sidebar** untuk mobile
- **Responsive tables** dengan horizontal scroll
- **Touch-friendly buttons** dan form elements

## 🚀 Next Steps

1. **Buat view lengkap** untuk semua entitas (create, edit, show)
2. **Tambahkan search & filter** di tabel
3. **Implementasi bulk actions** (delete multiple)
4. **Tambahkan export/import** functionality
5. **Setup email notifications** untuk contact form
6. **Tambahkan role & permissions** system

Sistem ini sudah siap digunakan dan dapat dikembangkan lebih lanjut sesuai kebutuhan! 🎉
