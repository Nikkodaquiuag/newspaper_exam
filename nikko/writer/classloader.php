<?php
require_once 'classes/Database.php';
require_once 'classes/User.php';
require_once 'classes/Article.php';

// Initialize objects
$databaseObj = new Database();
$userObj = new User();
$articleObj = new Article();

// Start session
$userObj->startSession();
