<?php
$conn = new mysqli("localhost","root","","dijimart");
if ($conn->connect_error) die("DB Error");

if (!isset($_GET['id'])) {
    die("Project not found");
}

$id = $_GET['id'];

$res = $conn->query("SELECT * FROM projects WHERE id='$id'");
if ($res->num_rows == 0) {
    die("Invalid project");
}

$project = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Project Details</title>
    <link rel="stylesheet" href="new page/css/buying page.css">
</head>
<body>

<header>
    <h1>Project Details</h1>
</header>

<section class="details">
    <div class="details-card">

        <h2><?php echo $project['title']; ?></h2>

        <p class="description">
            <?php echo nl2br($project['description']); ?>
        </p>

        <ul>
            <li><b>Category:</b> <?php echo $project['category']; ?></li>
            <li><b>Project ID:</b> <?php echo $project['id']; ?></li>
        </ul>

        <p class="price">₹<?php echo $project['price']; ?></p>

        <a href="buyer_details.php?id=<?php echo $project['id']; ?>">
    <button>Proceed to Payment</button>
</a>

        <br><br>

        <a href="project_page.php">
            <button class="back-btn">Back to list</button>
        </a>

    </div>
</section>

<footer>
    <p>&copy; 2025 Student Project Store</p>
</footer>


</body>
</html>
