<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

$statusMsg = "";

function clean($data){
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function sendMail($subject, $body, &$statusMsg){
    $mail = new PHPMailer(true);
    try{
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;

        /* Demo credentials (assignment purpose) */
        $mail->Username = "stevesmith87235@gmail.com";
        $mail->Password = "ywalvbjghbdofgqv";



        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom("stevesmith87235@gmail.com", "PowerBadii ERP");
        $mail->addAddress("shinushinu456@gmail.com");

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        $mail->send();
        $statusMsg = "Data submitted successfully.";
    }catch(Exception $e){
        $statusMsg = "Email sending failed (Demo Mode).";
    }
}

/* ===== FORM HANDLERS ===== */

if(isset($_POST['submit_student'])){
    $body = "<h3>Student Management</h3>
    Name: ".clean($_POST['student_name'])."<br>
    Roll No: ".clean($_POST['roll_no'])."<br>
    Course: ".clean($_POST['course'])."<br>
    Semester: ".clean($_POST['semester']);
    sendMail("Student Management Data", $body, $statusMsg);
}

if(isset($_POST['submit_staff'])){
    $body = "<h3>Staff Management</h3>
    Name: ".clean($_POST['staff_name'])."<br>
    Designation: ".clean($_POST['designation'])."<br>
    Salary: ".clean($_POST['salary']);
    sendMail("Staff Management Data", $body, $statusMsg);
}

if(isset($_POST['submit_exam'])){
    $body = "<h3>Exam Management</h3>
    Exam Name: ".clean($_POST['exam_name'])."<br>
    Exam Fee: ".clean($_POST['exam_fee']);
    sendMail("Exam Management Data", $body, $statusMsg);
}

if(isset($_POST['submit_attendance'])){
    $body = "<h3>Attendance & Leave</h3>
    Total Days: ".clean($_POST['total_days'])."<br>
    Present Days: ".clean($_POST['present_days'])."<br>
    Leave Days: ".clean($_POST['leave_days']);
    sendMail("Attendance Data", $body, $statusMsg);
}

if(isset($_POST['submit_admission'])){
    $body = "<h3>Admission & Fee</h3>
    Admission Date: ".clean($_POST['admission_date'])."<br>
    Admission Fee: ".clean($_POST['admission_fee']);
    sendMail("Admission Data", $body, $statusMsg);
}

if(isset($_POST['submit_hostel'])){
    $body = "<h3>Hostel Management</h3>
    Room No: ".clean($_POST['room_no'])."<br>
    Hostel Fee: ".clean($_POST['hostel_fee']);
    sendMail("Hostel Management Data", $body, $statusMsg);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>PowerBadii School ERP</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    
body{font-family:Arial;background:#f4f6f8;margin:0
    }

header{background:#083b6f;color:#fff;padding:14px 40px;display:flex;justify-content:space-between;position:sticky;top:0;z-index:1000
    }

nav a{color:#fff;margin-left:15px;text-decoration:none;font-size:14px
    }

section{background:#fff;width:95%;max-width:1200px;margin:30px auto;padding:30px;border-radius:4px
    }

input{width:100%;padding:12px;margin-bottom:12px;border:1px solid #ccc
}
button{width:100%;padding:12px;background:#083b6f;color:#fff;border:none;cursor:pointer
    }
button:hover{background:#062f59
    }
h1,h2{margin-bottom:10px
    }
h3{margin-top:25px
    }
ul li{margin-bottom:6px
    }
footer{background:#083b6f;color:#fff;text-align:center;padding:12px
    }
.msg{color:green;font-weight:bold
    }

/* DEMO BADGE */
.demo-badge{
    background:#ff9800; color:#fff; padding:6px 12px; font-size:13px; border-radius:3px; display:inline-block; margin-bottom:10px;
}

@media(max-width:768px){
header{flex-direction:column;align-items:flex-start}
nav{margin-top:8px}
}

/* ===== ERP FEATURES VERTICAL MARQUEE (MINIMAL CHANGE) ===== */
.features-marquee{ height:220px; overflow:hidden; border:1px solid #ddd; background:#f9fafb; padding:10px; margin-top:20px;
        }

.features-marquee ul{ padding-left:20px; animation: scrollUp 14s linear infinite;
        }

.features-marquee li{ font-size:14px; margin:8px 0;
        }

@keyframes scrollUp{
    0%{
        transform: translateY(100%);
    }
    100%{
        transform: translateY(-100%);
    }
}

</style>
</head>
<body>

<!-- DEMO MARQUEE -->
<marquee behavior="scroll" direction="left" scrollamount="6" style="background:#083b6f;color:#fff;padding:8px;font-size:14px;font-weight:600;">
PowerBadii School ERP Demo Project | MCA Assignment | Email functionality implemented using PHPMailer (Demo Mode)
</marquee>

<header>
    <h3>PowerBadii</h3>
    <nav>
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#features">Features</a>
        <a href="#erp">ERP</a>
        <a href="#contact">Contact</a>
        <a href="#privacy">Privacy</a>
    </nav>
</header>

<section id="home">
<div class="demo-badge">Demo Project (Static Assignment)</div>
<h1>Smart School ERP Solution</h1>
<p>Designed for modern educational institutions.</p>
<p class="msg"><?= $statusMsg ?></p>
</section>

<section id="about">
<h2>About Us</h2>
<p>Company: PowerBadii</p>
<p>Location: Vijayawada, Andhra Pradesh – 521110</p>
<p>Email: demo@powerbadii.com</p>
</section>

<section id="features">
<h2>ERP Features</h2>

<div class="features-marquee">
<ul>
<li>Student Management</li>
<li>Staff Management</li>
<li>Fee Management</li>
<li>Exam Management</li>
<li>Attendance & Leave</li>
<li>Admission and Fee Management</li>
<li>Hostel Management</li>
<li>SMS Alerts</li>
<li>Student Mobile App</li>
<li>Staff Mobile App</li>
<li>Management Mobile App</li>
</ul>
</div>

</section>


<section id="erp">
<h2>ERP Modules</h2>

<h3>Student Management</h3>
<form method="post">
<input name="student_name" required placeholder="Student Name">
<input name="roll_no" required placeholder="Roll Number">
<input name="course" required placeholder="Course">
<input name="semester" required placeholder="Semester">
<button name="submit_student">Submit Student Data</button>
</form>

<h3>Staff Management</h3>
<form method="post">
<input name="staff_name" required placeholder="Staff Name">
<input name="designation" required placeholder="Designation">
<input name="salary" type="number" required placeholder="Salary">
<button name="submit_staff">Submit Staff Data</button>
</form>

<h3>Exam Management</h3>
<form method="post">
<input name="exam_name" required placeholder="Exam Name">
<input name="exam_fee" type="number" required placeholder="Exam Fee">
<button name="submit_exam">Submit Exam Data</button>
</form>

<h3>Attendance & Leave</h3>
<form method="post">
<input name="total_days" type="number" required placeholder="Total Working Days">
<input name="present_days" type="number" required placeholder="Present Days">
<input name="leave_days" type="number" required placeholder="Leave Days">
<button name="submit_attendance">Submit Attendance</button>
</form>

<h3>Admission & Fee</h3>
<form method="post">
<input name="admission_date" type="date" required>
<input name="admission_fee" type="number" required placeholder="Admission Fee">
<button name="submit_admission">Submit Admission</button>
</form>

<h3>Hostel Management</h3>
<form method="post">
<input name="room_no" required placeholder="Room Number">
<input name="hostel_fee" type="number" required placeholder="Hostel Fee">
<button name="submit_hostel">Submit Hostel Data</button>
</form>
</section>

<section id="contact">
<h2>Contact / Demo Support</h2>
<p>Email: demo@powerbadii.com</p>
<p>Phone: +91 98765 43210</p>
</section>

<section id="privacy">
<h2>Privacy Policy</h2>
<p>No personal data is stored. Information is used only for demo and communication purposes.</p>
</section>

<footer>
<p>© PowerBadii School ERP</p>
</footer>

<!-- DEMO JS -->
<script>
document.querySelectorAll("form").forEach(form => {
    form.addEventListener("submit", () => {
        setTimeout(() => {
            alert("Demo Mode: Data submitted successfully.\nEmail logic implemented using PHPMailer.");
        }, 300);
    });
});

// Auto-hide message
setTimeout(() => {
    const msg = document.querySelector(".msg");
    if(msg) msg.style.display = "none";
}, 4000);
</script>

</body>
</html>
