<?php
session_start();

const DB_HOST = "127.0.0.1"; // or localhost
const DB_USER = "root";
const DB_PWD = "";
const DB_NAME = "house_rent_db";

$dbConn = mysqli_connect(DB_HOST, DB_USER, DB_PWD, DB_NAME);

// echo !empty($dbConn) ? "connection successful" : "could not connect to the database";

$randomNum = rand(0, 999999);
$now = date("d-m-Y h:i:s");
$errors = [];