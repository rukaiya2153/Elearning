<?php
session_start();
if(isset($_SESSION['user_id'])){
    echo "1"; // logged in
} else {
    echo "0"; // not logged in
}
?>
