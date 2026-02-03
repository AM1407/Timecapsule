<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Archive</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            /* Flexbox essentials must stay here or in your main file */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .navbar {
            background-color: #333;
            color: #fff;
            padding: 20px;
            text-align: center;
            flex-shrink: 0; /* Keep nav from squishing */
        }
        .navbar h1 { margin: 0; font-size: 2rem; }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>Welcome to the Time Capsule</h1>
    </nav>
    ```

