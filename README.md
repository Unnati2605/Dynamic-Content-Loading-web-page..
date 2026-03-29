# Smart Student Dashboard - Run Instructions (XAMPP)

Follow these step-by-step instructions to correctly deploy and run the Smart Student Dashboard project on your local machine using XAMPP.

---

### Step 1: Place the Project Folder in `htdocs`
XAMPP uses the `htdocs` directory as the root folder for serving websites.
1. Locate your XAMPP installation folder (usually `C:\xampp` on Windows).
2. Open the `htdocs` folder (`C:\xampp\htdocs`).
3. Copy your entire project folder (`smart_student_dashboard`) and paste it inside the `htdocs` directory.
   - **Correct Path Structure:** `C:\xampp\htdocs\smart_student_dashboard\index.html`

### Step 2: Start Apache and MySQL Servers
1. Open the **XAMPP Control Panel**.
2. Find **Apache** in the list of modules and click the **Start** button next to it. Wait until the background turns green.
3. Find **MySQL** in the list and click the **Start** button. Wait until the background turns green.

### Step 3: Import the Database via phpMyAdmin
Before the application can work, you need to set up the database.
1. Open your web browser (Chrome, Edge, Firefox, etc.).
2. In the address bar, type exactly: `http://localhost/phpmyadmin` and press Enter.
3. In phpMyAdmin, look at the top navigation bar and click the **Import** tab.
4. Under "File to import", click the **Choose File** button.
5. Browse to your project folder (`C:\xampp\htdocs\smart_student_dashboard`) and select the `database.sql` file.
6. Scroll down to the bottom of the page and click the **Go** (or Import) button.
7. You should see a green success message saying the import has been successfully finished. (This sequence automatically creates the `student_dashboard` database and populates the `subjects`, `notes`, and `results` tables).

### Step 4: Open the Project in your Browser
1. Open a new tab in your web browser.
2. Type in the following URL and press Enter:
   `http://localhost/smart_student_dashboard/`
3. You should now see the Premium Smart Student Dashboard load up! Try clicking the sidebar links to see the dynamic Fetch API in action.

---

### Troubleshooting Common Errors

**Error: "Database connection failed" (PDO Exception)**
- *Cause*: The database hasn't been imported, the XAMPP MySQL server isn't running, or the credentials in `config.php` are wrong.
- *Fix*: Ensure MySQL is showing as green in XAMPP. Ensure you successfully completed Step 3. If you have a custom MySQL password, edit `config.php` and change `$password = '';` to your actual password.

**Error: Apache won't start (Port 80/443 in use)**
- *Cause*: Another application (like Skype, VMware, or IIS) is already using the default port 80.
- *Fix 1*: Close applications that might be grabbing the port.
- *Fix 2*: Change the Apache port.
  1. In XAMPP Control Panel, click **Config** next to Apache -> `httpd.conf`.
  2. Press Ctrl+F and find `Listen 80`. Change it to `Listen 8080`.
  3. Find `ServerName localhost:80`. Change it to `ServerName localhost:8080`.
  4. Save the file and start Apache.
  5. *Note: You must now access the project via `http://localhost:8080/smart_student_dashboard/` and phpMyAdmin via `http://localhost:8080/phpmyadmin/`.*

**Error: Content blocks are failing to load (Red UI error)**
- *Cause*: The PHP files cannot be executed. You might be opening `index.html` directly from your file explorer instead of through XAMPP.
- *Fix*: You *cannot* run this project by double-clicking the HTML file (making the URL start with `file:///C:/...`). You MUST access it through the local server by typing `http://localhost/smart_student_dashboard/` in your browser.
