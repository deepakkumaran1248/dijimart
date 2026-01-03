<?php
if (!isset($_GET['id'])) {
    die("Project not found");
}
$project_id = $_GET['id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Buyer Details</title>
<style>
body{font-family:Arial;background:#f4f6f8}
.box{
    max-width:400px;
    margin:50px auto;
    background:#fff;
    padding:25px;
    border-radius:10px;
}
input,button{
    width:100%;
    padding:10px;
    margin:10px 0;
}
button{
    background:#1e88e5;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
</style>
</head>
<body>

<div class="box">
    <h2>Enter Buyer Details</h2>

    <form action="payment.php" method="POST">
        <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">

        <input type="text" name="name" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email ID" required>

        <input type="tel" name="mobile" placeholder="Mobile Number" required>

        <button type="submit">Continue to Payment</button>
    </form>
</div>

</body>
</html>
