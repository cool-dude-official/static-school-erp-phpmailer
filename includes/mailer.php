<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require "PHPMailer/src/PHPMailer.php";
require "PHPMailer/src/SMTP.php";
require "PHPMailer/src/Exception.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name=$_POST['name'];
$phone=$_POST['phone'];
$school=$_POST['school'];
$designation=$_POST['designation'];
$location=$_POST['location'];

$mail=new PHPMailer(true);

try{
$mail->isSMTP();
$mail->Host='smtp.gmail.com';
$mail->SMTPAuth=true;
$mail->Username='demo@powerbadii.com';
$mail->Password='APP_PASSWORD';
$mail->SMTPSecure='tls';
$mail->Port=587;

$mail->setFrom('demo@powerbadii.com','PowerBadii ERP');
$mail->addAddress('vijayramella@powerbadii.com');

$mail->isHTML(true);
$mail->Subject='New ERP Demo Request';
$mail->Body="
Name: $name <br>
Phone: $phone <br>
School: $school <br>
Designation: $designation <br>
Location: $location
";

$mail->send();
$status="✅ Demo request sent successfully!";
}catch(Exception $e){
$status="❌ Email failed";
}
}
?>
