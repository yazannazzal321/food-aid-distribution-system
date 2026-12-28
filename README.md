\# Food Aid Distribution Management System



A Laravel web application for managing food aid distribution to families in Gaza.



\## Main Features



\- Family and family member management.

\- Admin, Employee, and Citizen accounts.

\- Food packages and inventory management.

\- Distribution cycles.

\- Automatic beneficiary selection.

\- Distribution tracking and receipt confirmation.

\- Family data validation.

\- Reports and audit history.



\## Technologies



\- Laravel 13

\- PHP 8.4+

\- MySQL

\- Blade

\- Livewire

\- JavaScript



\## Installation



1\. Clone the repository.

2\. Install dependencies:



&#x20;  `composer install`



&#x20;  `npm install`



3\. Copy `.env.example` to `.env`.

4\. Create a MySQL database named `food\_aid\_system`.

5\. Import `database/schema.sql` into the empty database.

6\. Configure database credentials in `.env`.

7\. Generate the application key:



&#x20;  `php artisan key:generate`



8\. Build frontend assets:



&#x20;  `npm run build`



9\. Create your own administrator account using Laravel Tinker.

10\. Start the application:



&#x20;  `php artisan serve`



Open `http://127.0.0.1:8000`.



\## Database



The `database/schema.sql` file contains the database structure only, without family records, user accounts, or distribution data.



The migrations folder does not yet contain all application tables. Use the supplied schema when setting up a fresh database.



\## Tests



Run distribution tests:



`php artisan test --filter=DistributionReceiveTest`



Current result: 5 passed, 26 assertions.



\## Security



\- Never upload `.env` or database backups.

\- Never upload real beneficiary information.

\- Each team member must use their own credentials.



\## Team



University Graduation Project — Food Aid Distribution Management System.

