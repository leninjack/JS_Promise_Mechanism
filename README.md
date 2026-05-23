🌍 A focused project designed to demonstrate and test the Asynchronous Promise mechanism in JavaScript using the Fetch API.





🚀 Key Features

\-Dynamic Data Fetching: Countries and cities are loaded asynchronously from a MySQL database based on user selection.



\-Asynchronous Transactions: Uses the Fetch API (Promises) to send POST requests to the backend without refreshing the page.



\-Full-Stack Integration: A PHP REST-like API handles database queries and performs currency conversion logic.



\-Persistent Storage: All transactions are logged into a structured MySQL database.





🛠️ Tech Stack

\-Frontend: JavaScript (ES6+), HTML5, CSS3.



\-Backend: PHP (PDO for secure database interaction).



\-Database: MySQL.



\-Tools: Composer for dependency management (optional).





📂 Project Structure

index.html: The user interface with a clean, responsive design.



script.js: Contains the core logic for Promises, Event Listeners, and DOM manipulation.



api.php: The backend engine handling GET (fetch data) and POST (save transaction) requests.



converter\_app.sql: Complete database schema and seed data for easy setup.





⚙️ Setup Instructions

1 Database: Import converter\_app.sql into your local MySQL server (e.g., XAMPP, WAMP, or Laragon).



2 Configuration: Ensure your database credentials in api.php match your local setup:



$host = 'localhost';

$db   = 'converter\_app';

$user = 'root';

$pass = '';



3 Run: Open the project folder in your local server environment and navigate to index.html.













