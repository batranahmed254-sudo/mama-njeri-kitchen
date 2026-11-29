# Mama Njeri's Kitchen

A responsive, one-page restaurant website built with HTML, CSS, JavaScript, PHP and MySQL for XAMPP.

## Project structure

```text
Mama-Njeri-Kitchen/
├── index.php
├── html/index.html
├── css/style.css
├── javascript/script.js
├── php/db.php
├── php/reserve.php
├── database/mama_njeri_kitchen.sql
└── images/README.txt
```

## Run locally with XAMPP

1. Install and open XAMPP. Start **Apache** and **MySQL**.
2. Copy the whole `Mama-Njeri-Kitchen` folder into `C:\xampp\htdocs\`.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Choose **Import**, select `database/mama_njeri_kitchen.sql`, and import it. This creates the database and reservations table.
5. If your MySQL root account has a password, update `$password` in `php/db.php`.
6. Visit `http://localhost/Mama-Njeri-Kitchen/`.

The home page is `html/index.html`; the root `index.php` redirects to it. The reservation form posts to `php/reserve.php`, which validates the submitted data again on the server and inserts it using a PDO prepared statement.

## Test the reservation form

- Submit with empty or invalid fields; browser-side JavaScript/HTML validation should stop the submission.
- Submit valid details with a future date.
- In phpMyAdmin, open `mama_njeri_kitchen` → `reservations` to view the saved record.
- Never use the sample root database credentials on a public production server. Use a dedicated database user and enable HTTPS before deployment.

## Images

The design references illustrative Unsplash photographs by remote image URL so the site displays without setup. See `images/README.txt` for instructions to save locally licensed images into the images folder and update the paths. Check each provider's current licence and attribution requirements before redistribution.

## Publish to GitHub

Create a **public** repository named `Mama-Njeri-Kitchen` on GitHub, then run these commands in the project folder (replace the URL with your own repository URL):

```bash
git init
git add .
git commit -m "Build Mama Njeri's Kitchen restaurant website"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/Mama-Njeri-Kitchen.git
git push -u origin main
```

Copy the resulting repository URL into your assignment submission textbox. GitHub publishing and assignment submission require signing in and must be completed from your account.
