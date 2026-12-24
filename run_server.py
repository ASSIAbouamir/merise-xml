import os
import sys
import urllib.request
import zipfile
import shutil
import subprocess
import threading
import webbrowser

# Define paths
DOC_ROOT = os.path.dirname(os.path.abspath(__file__))
PHP_DIR = os.path.join(DOC_ROOT, ".php")
# Use the installed PHP when there is one; otherwise a local copy (Windows only).
PHP_EXE = shutil.which("php") or os.path.join(PHP_DIR, "php.exe")
PHP_ZIP = os.path.join(PHP_DIR, "php.zip")
PHP_URL = "https://windows.php.net/downloads/releases/archives/php-8.2.12-nts-Win32-vs16-x64.zip"

def setup_php():
    if os.path.exists(PHP_EXE):
        print(f"[*] PHP already configured at: {PHP_EXE}")
        return True

    if os.name != "nt":
        print("[-] PHP not found. Install PHP 8 with the xml extension, then run this script again.")
        return False

    print(f"[*] PHP not found. Setting up in: {PHP_DIR}")
    os.makedirs(PHP_DIR, exist_ok=True)

    try:
        print(f"[*] Downloading PHP 8.2.12 from {PHP_URL}...")
        # Custom opener to set a User-Agent header (some servers block default python agent)
        opener = urllib.request.build_opener()
        opener.addheaders = [('User-agent', 'Mozilla/5.0')]
        urllib.request.install_opener(opener)
        
        urllib.request.urlretrieve(PHP_URL, PHP_ZIP)
        print("[+] Download complete!")

        print("[*] Extracting PHP archive...")
        with zipfile.ZipFile(PHP_ZIP, 'r') as zip_ref:
            zip_ref.extractall(PHP_DIR)
        print("[+] Extraction complete!")

        # Clean up zip
        if os.path.exists(PHP_ZIP):
            os.remove(PHP_ZIP)
        return True
    except Exception as e:
        print(f"[-] Error setting up PHP: {e}")
        return False

def run_server():
    if not setup_php():
        print("[-] Cannot start server without PHP.")
        sys.exit(1)

    print(f"[*] Document root: {DOC_ROOT}")
    print("[*] Starting local PHP server on http://127.0.0.1:8000 ...")
    print("[*] Press Ctrl+C to stop the server.")

    # Open the browser automatically after 1.5 seconds
    try:
        # Launch browser to index page
        threading.Timer(1.5, webbrowser.open, ["http://127.0.0.1:8000/index.php"]).start()
    except Exception as e:
        print(f"[-] Failed to open browser automatically: {e}")

    try:
        # Start built-in PHP web server
        # We run it synchronously so logs print directly
        subprocess.run([PHP_EXE, "-S", "127.0.0.1:8000"], cwd=DOC_ROOT)
    except KeyboardInterrupt:
        print("\n[*] Server stopped.")

if __name__ == "__main__":
    run_server()
