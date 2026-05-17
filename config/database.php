<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "employee_mgmt"
);

if(!$conn){
    die("Database Connection Failed");
}