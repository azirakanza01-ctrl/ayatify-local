# AyatIfy

AyatIfy is a static Quran-learning website with pages for personal learning, group learning, mentoring, articles, and site information.

## Run locally

Run the project through a PHP/MySQL web server (for example, XAMPP); opening `index.html` directly will not support database features. Configure the `ayatify` database connection in `config.php`.

## Group Learning data

Group Learning requires PHP, MySQL, and a signed-in AyatIfy account. Configure the database connection in `config.php`; the `group_learning_states` table is created automatically on the first visit. Each account's groups and activity are stored separately in that table and can be viewed in phpMyAdmin.

Mentor System data is stored separately for each mentor in `mentor_system_states`. Its table is also created automatically on the first visit; setoran hafalan remain in `hafalan_submissions`.

Contact form submissions are saved in the `contact_messages` table, which is created automatically when the first valid message is sent. View submitted messages in the `ayatify` database through phpMyAdmin.

## GitHub Pages

Publish the `main` branch from the repository root. Keep `index.html` and the `assets` folder at the root level.

## Credits and license

The original Hopewell template design and code are credited to K29Solutions and distributed by ThemeWagon under the MIT license. AyatIfy customizations build on that template.
