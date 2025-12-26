import webbrowser
import socket
import time
import os
import sys

# --- KONFIGURASI ---
PROJECT_URL = "http://localhost/beasiswa_yatim"
XAMPP_PATH = r"C:\xampp\xampp-control.exe"  # Lokasi standar XAMPP
PORT = 80  # Port standar Apache

def cek_server_berjalan(host="localhost", port=80):
    """Mengecek apakah Apache sudah Start"""
    a_socket = socket.socket(socket.AF_INET, socket.SOCK_STREAM)
    location = (host, port)
    result_of_check = a_socket.connect_ex(location)
    a_socket.close()
    return result_of_check == 0

def main():
    print("\n" + "="*50)
    print("   🚀  PEDULI YATIM LAUNCHER (PYTHON VERSION)   ")
    print("="*50 + "\n")

    print(f"[INFO] Mengecek koneksi ke {PROJECT_URL}...")
    
    # 1. Cek apakah Server (Apache) sudah jalan?
    if cek_server_berjalan("localhost", PORT):
        print("[OK]   Server Apache terdeteksi aktif.")
    else:
        print("[FAIL] Server Apache (XAMPP) BELUM NYALA!")
        print(f"[INFO] Mencoba membuka XAMPP Control Panel di: {XAMPP_PATH}")
        
        if os.path.exists(XAMPP_PATH):
            try:
                os.startfile(XAMPP_PATH)
                print("[HINT] Silakan klik tombol 'Start' pada Apache dan MySQL di XAMPP!")
                input("      Tekan ENTER jika sudah menyalakan XAMPP... ")
            except:
                print("[ERR]  Gagal membuka XAMPP otomatis. Silakan buka manual.")
        else:
            print("[ERR]  File xampp-control.exe tidak ditemukan.")
            print("       Pastikan XAMPP sudah terinstall dan dinyalakan manual.")
            input("      Tekan ENTER jika Anda sudah menyalakan XAMPP secara manual... ")

    # 2. Buka Browser
    print("\n[GO]   Membuka Aplikasi Beasiswa di Browser...")
    time.sleep(1)
    webbrowser.open(PROJECT_URL)
    
    print("\n[DONE] Selesai! Semoga lancar! 😎")
    print("="*50)

if __name__ == "__main__":
    main()