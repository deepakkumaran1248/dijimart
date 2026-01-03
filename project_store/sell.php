<?php
$conn = new mysqli("localhost", "root", "", "dijimart");
if ($conn->connect_error) die("Database Error");

$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Prevent empty submission
    if (
        empty($_POST['title']) ||
        empty($_POST['category']) ||
        empty($_POST['description']) ||
        empty($_POST['price']) ||
        empty($_POST['phone'])
    ) {
        die("Required fields missing");
    }

    $title = $_POST['title'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $phone = $_POST['phone'];

    // Create upload folder if not exists
    if (!is_dir("uploads")) {
        mkdir("uploads");
    }

    $project_file = "uploads/" . time() . "_" . $_FILES['project_file']['name'];
    $aadhar_file = "uploads/" . time() . "_" . $_FILES['aadhar_file']['name'];

    move_uploaded_file($_FILES['project_file']['tmp_name'], $project_file);
    move_uploaded_file($_FILES['aadhar_file']['tmp_name'], $aadhar_file);

    $sql = "INSERT INTO projects
    (title, category, description, price, project_file, phone, aadhar_file)
    VALUES
    ('$title','$category','$description','$price','$project_file','$phone','$aadhar_file')";

    if ($conn->query($sql)) {
        $success = true;
        header("refresh:2;url=project_page.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sell Project</title>
    <style>
        body{font-family:Arial;background:#f5f5f5}
        .box{max-width:600px;margin:30px auto;background:#fff;padding:20px;border-radius:10px}
        input,select,textarea,button{width:100%;padding:10px;margin:8px 0}
        button{background:#28a745;color:#fff;border:none}
        .success{background:#d4edda;padding:15px;border-radius:8px}
    </style>
</head>
<body>

<div class="box">
    <h2>Sell Your Project</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="text" name="title" placeholder="Project Title" required>

        <select name="category" required>
            <option value="">Select Category</option>
            <option>Web Development</option>
            <option>Mobile App</option>
            <option>Machine Learning</option>
            <option>IoT</option>
            <option>Final Year Project</option>
        </select>

        <textarea name="description" placeholder="Project Description" required></textarea>

        <input type="number" name="price" placeholder="Price ₹" required>

        <input type="file" name="project_file" required>

        <input type="number" name="phone" placeholder="Phone Number" required>

        <input type="file" name="aadhar_file" required>

        <button type="submit">Submit Project</button>
    </form>
</div>

<?php if ($success) { ?>
<div class="box success">
    <h3>✅ Project Submitted Successfully</h3>
    <p><b>Title:</b> <?= $title ?></p>
    <p><b>Category:</b> <?= $category ?></p>
    <p><b>Description:</b> <?= $description ?></p>
    <p><b>Price:</b> ₹<?= $price ?></p>
    <p><b>Phone:</b> <?= $phone ?></p>
    <p>Redirecting to Project Page...</p>
</div>
<?php } ?>

</body>
</html>
