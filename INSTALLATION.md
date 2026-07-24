# TinyRoom Essentials Installation

## Database information for this account

- Host: `localhost`
- Database: `hajjhas_Tinyroom`
- Username: `hajjhas_Tinyroom`
- Password: enter it privately; do not place it in GitHub.

## 1. Import the MySQL database

1. Open phpMyAdmin.
2. Select `hajjhas_Tinyroom` in the left menu.
3. Select **Import**.
4. Choose `database/install.sql`.
5. Select **Go**.
6. Confirm that tables such as `users`, `products`, `orders`, and `reviews` appear.

## 2. Add the database password

1. Open `config/config.php`.
2. Replace `PUT_YOUR_DATABASE_PASSWORD_HERE` with the real database password.
3. Keep the password inside the quotation marks.
4. Save the file.
5. Never send the password in chat or commit `config.php` to GitHub.

## 3. Upload the website

Upload the complete `TinyRoom_Store` folder to MyWeb so the public URL is:

`https://hajjhas.myweb.cs.uwindsor.ca/TinyRoom_Store/`

## 4. First administrator login

- Email: `admin@tinyroom.example`
- Temporary password: `TinyRoom2026!`

The website requires the administrator to choose a new private password after the first login.

## 5. Test the website

Test registration, login, product options, cart, checkout, order history, reviews,
questions, admin product editing, account disabling, order status, theme switching,
map, graph, video, audio and monitoring.

## Install on another website

1. Create a new MySQL database and user.
2. Import `database/install.sql`.
3. Copy `config/config.example.php` to `config/config.php`.
4. Enter the new host, database, username and password.
5. Change `APP_BASE_PATH` to the new folder path.
6. Upload the project files.
7. Change the temporary admin password.
