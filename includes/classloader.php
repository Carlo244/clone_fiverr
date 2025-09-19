<?php
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Offer.php';
require_once __DIR__ . '/../classes/Proposal.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Categories.php';


$databaseObj = new Database();
$offerObj = new Offer();
$proposalObj = new Proposal();
$userObj = new User();
$categories = new Categories();

$userObj->startSession();
?>