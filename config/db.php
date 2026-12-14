<?php
$conn = new mysqli('localhost', 'root', '', 'portfolio_db');
if ($conn->connect_error) die('Database connection failed: ' . $conn->connect_error);
$conn->set_charset('utf8mb4');
