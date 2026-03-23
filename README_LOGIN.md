# Aplikasi Login Desktop untuk Windows 11

Aplikasi form login modern untuk desktop Windows 11 yang dibuat menggunakan Python dan CustomTkinter.

## Fitur

- ✅ Tampilan modern dengan mode gelap/terang
- ✅ Form username dan password
- ✅ Toggle show/hide password
- ✅ Validasi input
- ✅ Tombol login, register, dan lupa password
- ✅ Responsif dan user-friendly
- ✅ Siap dikompilasi menjadi .exe

## Cara Menjalankan

### 1. Jalankan Langsung (Development)

```bash
python login_app.py
```

### 2. Build menjadi Executable (.exe)

**Di Windows:**
```bash
# Install PyInstaller jika belum
pip install pyinstaller

# Jalankan script build
build.bat
```

Atau manual:
```bash
pyinstaller --onefile --windowed --name="LoginApp" login_app.py
```

File `.exe` akan ada di folder `dist/LoginApp.exe`

## Kredensial Login Default

- **Username:** admin
- **Password:** 12345

## Kustomisasi

### Mengubah Tema
```python
ctk.set_appearance_mode("light")  # Mode terang
ctk.set_default_color_theme("green")  # Tema hijau
```

### Mengubah Logika Login
Edit fungsi `login()` di file `login_app.py`:

```python
def login(self):
    username = self.username_entry.get().strip()
    password = self.password_entry.get().strip()
    
    # Ganti dengan validasi database/API Anda
    if username == "admin" and password == "12345":
        # Login sukses
        ...
```

## Dependencies

- Python 3.8+
- customtkinter
- pillow
- pyinstaller (untuk build .exe)

Install dependencies:
```bash
pip install customtkinter pillow pyinstaller
```

## Struktur File

```
/workspace
├── login_app.py      # Source code aplikasi
├── build.bat         # Script build untuk Windows
├── README.md         # Dokumentasi ini
└── dist/             # Folder hasil build (setelah compile)
    └── LoginApp.exe  # File executable
```

## Catatan

Aplikasi ini dirancang untuk Windows 11 tetapi juga kompatibel dengan Windows 10 dan sistem operasi lainnya yang mendukung Python dan Tkinter.
