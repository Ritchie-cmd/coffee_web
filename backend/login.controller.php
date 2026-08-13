<?php
require_once 'db_connection.php';

$email = $_POST["email"];
$password = $_POST["password"];

$db = new Db();
$conn = $db->connect();

$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$email]);
$user = $stmt->fetch();

if(!$user){
    die("Email not found!");
}

if(password_verify($password, $user["password"])){
    session_start();

    $_SESSION["user_id"] = $user["id"];
    header("Location: ../index.php");
    exit;

} else {
    echo "WRONG PASSWORD!";
}

/*

require_once 'db_connection.php';


    Get the data from the login form.
    $_POST contains the values that the user typed.

$email = $_POST["email"];
$password = $_POST["password"];


    Create a Db object.
    Just like in Java:
    Scanner sc = new Scanner(System.in);

$db = new Db();


    Connect to the MySQL database.
    connect() returns a PDO object,
    so $conn stores the database connection.

$conn = $db->connect();


    SQL:
    Search for the user by email.

    We DO NOT search by:
    WHERE email = ? AND password = ?

    because the password stored in the database is HASHED.
    The password the user typed is NOT hashed.

$sql = "SELECT * FROM users WHERE email = ?";


    Prepare the SQL statement.
    This tells MySQL:
    "Get ready, I will give you the email later."

$stmt = $conn->prepare($sql);


    Execute the SQL.
    Replace the ? with the value inside $email.

$stmt->execute([$email]);


    Fetch one row from the database.

    Since we searched by email,
    we expect only ONE user.

    $user now contains something like:

    id        => 1
    fullname  => John
    email     => john@gmail.com
    password  => $2y$10$......

$user = $stmt->fetch();


    Check if the email exists.

    If fetch() found nothing,
    $user will be false.

if (!$user) {
    die("Email not found.");
}


    Compare the password.

    $password
        = the password the user just typed.

    $user["password"]
        = the hashed password stored in the database.

    password_verify() checks if they match.

    Returns:
    true  -> correct password
    false -> wrong password

if (password_verify($password, $user["password"])) {

    echo "LOGIN SUCCESSFUL!";

    // Later we will create a session here.
    // Example:
    // session_start();
    // $_SESSION["user_id"] = $user["id"];

} else {

    echo "WRONG PASSWORD.";

}
















1.
$email = $_POST["email"];
$password = $_POST["password"];

Gets the values that the user typed in the login form.

-----------------------------------------------------

2.
$db = new Db();

Creates a new Db object.

-----------------------------------------------------

3.
$conn = $db->connect();

Calls the connect() method.

connect() creates a PDO connection and returns it.

$conn now stores the connection to MySQL.

-----------------------------------------------------

4.
$sql = "SELECT * FROM users WHERE email = ?";

Search only by email.

We do NOT search by:

WHERE email = ? AND password = ?

because the password inside the database is already hashed.

The typed password is NOT hashed,
so they will never be exactly the same.

-----------------------------------------------------

5.
$stmt = $conn->prepare($sql);

Prepare the SQL statement.

Think of it as:
"MySQL, get this SQL ready."

-----------------------------------------------------

6.
$stmt->execute([$email]);

Run the SQL.

The ? is replaced by the value inside $email.

Example:

SELECT * FROM users
WHERE email = "john@gmail.com"

-----------------------------------------------------

7.
$user = $stmt->fetch();

Get one row from the database.

Since we searched by email,
we expect only one user.

$user now contains:

id
fullname
email
password

-----------------------------------------------------

8.
password_verify($password, $user["password"])

$password
=
The password the user just typed.

$user["password"]
=
The hashed password stored in the database.

password_verify() asks:

"Does this typed password match this hashed password?"

Returns:

true
false

-----------------------------------------------------

Login Flow

User types Email & Password
          │
          ▼
PHP gets the form data
          │
          ▼
Search database by email
          │
          ▼
Get one user row
          │
          ▼
Get the hashed password
          │
          ▼
password_verify()
          │
      ┌───┴────┐
      │        │
    true     false
      │        │
      ▼        ▼
 Login     Wrong Password
 Success

*/

?> 