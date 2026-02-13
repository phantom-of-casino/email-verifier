<?php
include "mailer.lib.php";

$fname = "";
$fmail = "";
$tomail = "";
$subject = "";
$message = "";
$html = 1;
$ssl = "";
$tls = "";
$port = 465;

if(isset($_POST["fname"]) && !empty($_POST["fname"]))
	$fname = $_POST["fname"];

if(isset($_POST["fmail"]) && !empty($_POST["fmail"]))
	$fmail = $_POST["fmail"];

if(isset($_POST["tomail"]) && !empty($_POST["tomail"]))
	$tomail = $_POST["tomail"];

if(isset($_POST["subject"]) && !empty($_POST["subject"]))
	$subject = $_POST["subject"];

if(isset($_POST["message"]) && !empty($_POST["message"]))
	$message = $_POST["message"];

if(isset($_POST["html"]) && !empty($_POST["html"]))
	$html = 1;
else
	$html = 0;

if(isset($_POST["ssl"]) && !empty($_POST["ssl"]))
	$ssl = "ssl";

if(isset($_POST["tls"]) && !empty($_POST["tls"]))
	$tls = "tls";

if(isset($_POST["port"]) && !empty($_POST["port"]))
	$port = $_POST["port"];

mailer($fname, $fmail, $tomail, $subject, $message, $html, $port, $ssl, $tls);
echo "Mail Sent Success!!";
?>