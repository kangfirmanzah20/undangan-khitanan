import customtkinter as ctk
from tkinter import messagebox
import sys

# Konfigurasi tampilan modern
ctk.set_appearance_mode("dark")  # Mode gelap (bisa diganti "light" untuk mode terang)
ctk.set_default_color_theme("blue")  # Tema warna: "blue", "green", "dark-blue"

class LoginApp(ctk.CTk):
    def __init__(self):
        super().__init__()
        
        # Konfigurasi jendela utama
        self.title("Aplikasi Login")
        self.geometry("400x500")
        self.resizable(False, False)
        
        # Frame utama
        self.main_frame = ctk.CTkFrame(self, corner_radius=10)
        self.main_frame.pack(padx=40, pady=40, fill="both", expand=True)
        
        # Judul
        self.title_label = ctk.CTkLabel(
            self.main_frame, 
            text="Selamat Datang",
            font=ctk.CTkFont(size=28, weight="bold")
        )
        self.title_label.pack(pady=(30, 10))
        
        self.subtitle_label = ctk.CTkLabel(
            self.main_frame, 
            text="Silakan login untuk melanjutkan",
            font=ctk.CTkFont(size=14),
            text_color="gray"
        )
        self.subtitle_label.pack(pady=(0, 30))
        
        # Field Username
        self.username_entry = ctk.CTkEntry(
            self.main_frame,
            placeholder_text="Username",
            height=45,
            corner_radius=8,
            font=ctk.CTkFont(size=14)
        )
        self.username_entry.pack(pady=(0, 15), padx=40, fill="x")
        
        # Field Password
        self.password_entry = ctk.CTkEntry(
            self.main_frame,
            placeholder_text="Password",
            show="•",
            height=45,
            corner_radius=8,
            font=ctk.CTkFont(size=14)
        )
        self.password_entry.pack(pady=(0, 25), padx=40, fill="x")
        
        # Checkbox Show Password
        self.show_password_var = ctk.BooleanVar()
        self.show_password_checkbox = ctk.CTkCheckBox(
            self.main_frame,
            text="Tampilkan Password",
            variable=self.show_password_var,
            command=self.toggle_password,
            font=ctk.CTkFont(size=12)
        )
        self.show_password_checkbox.pack(pady=(0, 20), padx=40, anchor="w")
        
        # Tombol Login
        self.login_button = ctk.CTkButton(
            self.main_frame,
            text="LOGIN",
            command=self.login,
            height=45,
            corner_radius=8,
            font=ctk.CTkFont(size=16, weight="bold"),
            hover_color="#1E5FBF"
        )
        self.login_button.pack(pady=(0, 20), padx=40, fill="x")
        
        # Tombol Register (opsional)
        self.register_button = ctk.CTkButton(
            self.main_frame,
            text="Belum punya akun? Daftar",
            command=self.register,
            fg_color="transparent",
            border_width=1,
            height=35,
            corner_radius=8,
            font=ctk.CTkFont(size=12),
            hover_color="#2B2B2B"
        )
        self.register_button.pack(pady=(0, 10), padx=40, fill="x")
        
        # Link lupa password
        self.forgot_password = ctk.CTkLabel(
            self.main_frame,
            text="Lupa Password?",
            font=ctk.CTkFont(size=12, underline=True),
            text_color="#4A9EFF",
            cursor="hand2"
        )
        self.forgot_password.pack(pady=(0, 20))
        self.forgot_password.bind("<Button-1>", lambda e: self.forgot_password_callback())
    
    def toggle_password(self):
        """Menampilkan/menyembunyikan password"""
        if self.show_password_var.get():
            self.password_entry.configure(show="")
        else:
            self.password_entry.configure(show="•")
    
    def login(self):
        """Fungsi login"""
        username = self.username_entry.get().strip()
        password = self.password_entry.get().strip()
        
        # Validasi sederhana (bisa disesuaikan dengan database/API)
        if not username or not password:
            messagebox.showerror("Error", "Username dan password harus diisi!")
            return
        
        # Contoh validasi hardcoded (ganti dengan logika Anda)
        if username == "admin" and password == "12345":
            messagebox.showinfo("Sukses", f"Selamat datang, {username}!\nLogin berhasil.")
            self.destroy()  # Tutup aplikasi login
            # Buka aplikasi utama di sini
        else:
            messagebox.showerror("Gagal", "Username atau password salah!")
            self.password_entry.delete(0, 'end')
    
    def register(self):
        """Fungsi register (placeholder)"""
        messagebox.showinfo("Info", "Fitur registrasi akan segera hadir!")
    
    def forgot_password_callback(self):
        """Callback untuk lupa password"""
        messagebox.showinfo("Info", "Silakan hubungi administrator untuk reset password.")

if __name__ == "__main__":
    app = LoginApp()
    app.mainloop()
