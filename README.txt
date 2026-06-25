====================================================
 MAGERWA Vehicle Tracking Management System
 PHP 8 + MySQL — XAMPP Setup Guide
====================================================

STEP 1 — Copy Files
---------------------
Copy the entire "magerwa" folder to:
    C:\xampp\htdocs\magerwa\

STEP 2 — Import the Database
------------------------------
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click the "SQL" tab
3. Paste setup.sql content and click "Go"

STEP 3 — Open the App
-----------------------
Go to: http://localhost/magerwa/login.php

Default Login
  Email:    admin@magerwa.rw
  Password: Admin@1234

STEP 4 — If you rename the folder
------------------------------------
If you use a folder name other than "magerwa", open
bootstrap.php and change this line:

    define('BASE', '/magerwa');

to match your actual folder name, e.g.:
    define('BASE', '/vts');

====================================================
 POSTMAN API ENDPOINTS
====================================================
Base: http://localhost/magerwa

POST  /api/auth/signup.php       Register admin
POST  /api/auth/login.php        Login
GET   /api/clients/index.php     List clients
POST  /api/clients/index.php     Create client
PUT   /api/clients/index.php     Update client (send id)
PATCH /api/clients/index.php     Update client (send id)
DELETE /api/clients/index.php    Delete client (send id)
GET   /api/vehicles/index.php    List vehicles
POST  /api/vehicles/index.php    Add vehicle
PUT   /api/vehicles/index.php    Update vehicle (send id)
PATCH /api/vehicles/index.php    Update vehicle (send id)
DELETE /api/vehicles/index.php   Delete vehicle (send id)
GET   /api/linkage/index.php     List registrations
POST  /api/linkage/index.php     Link vehicle to client

All POST bodies: JSON with Content-Type: application/json
Auth: session-based — POST login first, then use cookie.
====================================================
