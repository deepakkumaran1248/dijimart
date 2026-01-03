<?php
$conn = new mysqli("localhost", "root", "", "dijimart");
if ($conn->connect_error) die("Database Error");

/* -----------------------------
   GET BUYER & PROJECT DATA
--------------------------------*/
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid Access");
}

$project_id = $_POST['project_id'];
$name   = $_POST['name'];
$email  = $_POST['email'];
$mobile = $_POST['mobile'];

$res = $conn->query("SELECT * FROM projects WHERE id='$project_id'");
if ($res->num_rows == 0) die("Project not found");

$project = $res->fetch_assoc();

/* -----------------------------
   PAYMENT CONFIG
--------------------------------*/
$upi_id = "rajsothiraj@ibl";   // 🔴 CHANGE TO YOUR UPI ID
$amount = $project['price']; // FIXED AMOUNT FROM PROJECT
$paid = false;

/* -----------------------------
   AFTER PAYMENT CONFIRM
--------------------------------*/
if (isset($_POST['confirm_payment'])) {

    $subject = "Project Purchase - " . $project['title'];

    $message = "
Hello $name,

Thank you for your payment.

Project Details:
-----------------------
Title     : {$project['title']}
Category  : {$project['category']}
Price     : ₹{$amount}

Project Download Link:
http://localhost/dijimart/{$project['project_file']}

If you face any issue, contact us.

Regards,
DIJIMART
";

    $headers = "From: dijimart@localhost";

    mail($email, $subject, $message, $headers);
    $paid = true;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>UPI Payment</title>
<style>
body{font-family:Arial;background:#f4f6f8}
.box{
    max-width:420px;
    margin:40px auto;
    background:#fff;
    padding:25px;
    border-radius:10px;
    text-align:center;
}
.qr{
    width:220px;
    margin:15px auto;
}
button{
    width:100%;
    padding:12px;
    background:#28a745;
    color:#fff;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
.info{
    font-size:14px;
    color:#444;
}
</style>
</head>
<body>

<div class="box">

<?php if (!$paid) { ?>

    <h2>Pay ₹<?php echo $amount; ?></h2>
    <p><b><?php echo $project['title']; ?></b></p>

    <p class="info">
        Name: <?php echo $name; ?><br>
        Email: <?php echo $email; ?><br>
        Mobile: <?php echo $mobile; ?>
    </p>

    <!-- UPI QR CODE WITH FIXED AMOUNT -->
    <img class="qr"
        src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=upi://pay?pa=<?php echo urlencode($upi_id); ?>&pn=DIJIMART&am=<?php echo $amount; ?>&cu=INR">

    <p><b>UPI ID:</b> <?php echo $upi_id; ?></p>

    <form method="POST">
        <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">
        <input type="hidden" name="name" value="<?php echo $name; ?>">
        <input type="hidden" name="email" value="<?php echo $email; ?>">
        <input type="hidden" name="mobile" value="<?php echo $mobile; ?>">

        <button name="confirm_payment">I Have Paid</button>
    </form>

<?php } else { ?>

    <h2>✅ Payment Successful</h2>
    <p>Project details have been sent to:</p>
    <p><b><?php echo $email; ?></b></p>
    <p>This page will close automatically.</p>

    <script>
        setTimeout(() => {
            window.close();
        }, 4000);
    </script>

<?php } ?>

</div>

</body>
</html>
