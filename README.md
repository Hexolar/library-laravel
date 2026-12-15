# Library

A simple Laravel website for a city library. Employees log in on a welcome page, see the loans table, and can add, edit, filter and delete loans.

Built with Laravel, PostgreSQL and Laragon.

---

## For developers

### Requirements

- Laragon (PHP 8.2 or newer, Composer)
- PostgreSQL (version 18 or 19) installed as a Windows service
- HeidiSQL
- PHP extensions `pdo_pgsql` and `pgsql` enabled (Laragon: `Menu > PHP > Extensions`)

### 1. Install the project

Put the project folder in `C:\laragon\www\library`, then in the Laragon terminal:

```bash
cd C:\laragon\www\library
composer install
```

### 2. Set up the `.env` file

If there is no `.env` file, copy `.env.example` and rename the copy to `.env`. Then change these lines:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=library
DB_USERNAME=postgres
DB_PASSWORD=your_password

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

- `DB_PASSWORD` is the password you set when installing PostgreSQL. It can be different on every computer.
- The last three lines store sessions, cache and queues in files. Without them the site crashes with `relation "sessions" does not exist`, because the database only contains the library tables.

Then generate the app key and clear the config cache:

```bash
php artisan key:generate
php artisan config:clear
```

### 3. Import the database with HeidiSQL

The database is in `database/migrations/library.sql`. It creates all the tables (`branches`, `categories`, `books`, `customers`, `employees`, `loans`) and fills them with sample data.

1. Open HeidiSQL and create a session with these settings:
   - Network type: `PostgreSQL (TCP/IP)`
   - Library: `libpq-12.dll`
   - Hostname / IP: `127.0.0.1`
   - User: `postgres`
   - Password: your PostgreSQL password
   - Port: `5432`
2. Click `Open`, go to the `Query` tab and run:

   ```sql
   CREATE DATABASE library ENCODING 'UTF8';
   ```

3. Open the Session manager (`File > Session manager`), select your session, type `library` in the **Databases** field, click `Save`, then `Open`.
4. Check that you are in the right database by running:

   ```sql
   SELECT current_database();
   ```

   It must return `library`.
5. Go to `File > Load SQL file` and pick `database/migrations/library.sql`, or paste its contents into the `Query` tab. Press `F9` to run it.
6. Expand `public` in the left panel and press `F5`. You should see 6 tables.

HeidiSQL shows the schemas of the connected database (`public`), not a list of databases. That is normal.

> Do not run `php artisan migrate`. The tables already come from `library.sql`.
> Do not run the seeder if you imported `library.sql`. The data is already there, and running it again fails because emails and category names are unique.

### 4. Run the site

In the Laragon terminal:

```bash
php artisan serve
```

Open `http://127.0.0.1:8000`. With Laragon's auto virtual hosts, `http://library.test` works too.

### Troubleshooting

| Problem | Fix |
|---|---|
| `could not find driver` | Enable `pdo_pgsql` and `pgsql` in Laragon's PHP extensions and restart Laragon. |
| `password authentication failed` | `DB_PASSWORD` in `.env` does not match the PostgreSQL password. Run `php artisan config:clear` after changing it. |
| `relation "sessions" does not exist` | Add the three `SESSION_DRIVER`, `CACHE_STORE` and `QUEUE_CONNECTION` lines to `.env`. |
| Encryption or `APP_KEY` error | Run `php artisan key:generate`. |
| Styles not updating | Reload the page with `Ctrl + F5`. |

---

## For employees

### Welcome page

The first page shows a card for every employee with their name, a **Log in** button, their current status and a dropdown.

**Statuses**

- **Available**: the employee is free but not using the system.
- **Unavailable**: the employee is not working. An unavailable employee cannot log in.
- **Active**: the employee is logged in and using the system. This status is set automatically and cannot be picked from the dropdown.

**Changing availability**

Use the dropdown on your card and choose **Available** or **Unavailable**. The status changes immediately.

**Logging in**

1. Make sure your status is **Available**. If it says **Unavailable**, switch it to **Available** first.
2. Click **Log in** on your card.
3. Your status becomes **Active** and the loans page opens.

### Loans page

The table shows every loan with the book, its category, the reader, the employee who issued it, the loan date and the return date. A dash in the return column means the book has not been returned yet.

**Filtering**

Use the green bar above the table. You can combine the filters:

- **Category**: show only books from one category.
- **No / Līdz**: show loans issued from a date, and returned up to a date. The end date cannot be earlier than the start date, otherwise a red message appears.
- **Visas / Atgrieztas / Neatgrieztas**: show all loans, only returned ones, or only the ones still out.

Click **Filtrēt** to apply the filters and **Notīrīt** to clear them. If nothing matches, the table shows a message that no loans were found.

**Adding a loan**

1. Click **Pievienot izsniegumu**.
2. Start typing the book title. The list narrows down as you type. Pick the book, and its category fills in automatically.
3. Type the reader's name. A new reader is added automatically.
4. Choose the employee from the dropdown.
5. Click **Saglabāt**. The loan gets today's date.

**Editing a loan**

1. Click **Rediģēt** on the row.
2. Change the book, reader, employee or dates. The return date can stay empty while the book is out, and it cannot be earlier than the loan date.
3. Click **Saglabāt**.

**Deleting a loan**

Click **Dzēst** on the row and confirm the popup. A deleted loan cannot be restored.

### Leaving

Click **Atpakaļ** at the top of the loans page. You are logged out and your status goes back to **Available**. If you leave the page without clicking it, your status stays **Active**.
