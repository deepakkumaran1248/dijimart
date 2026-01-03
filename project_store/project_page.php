<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "dijimart");
if ($conn->connect_error) {
    die("Database Connection Failed");
}

$result = $conn->query("SELECT * FROM projects ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Project Buy Page</title>
    <link rel="stylesheet" href="new page/css/project list.css">
    <style>
        .wel {
  display: flex;
  justify-content: center;
  align-items: center;
  /*height: 2vh; /* full screen height */
  font-size: 20px;
  font-weight: 600;
}

    </style>
</head>
<body>
<div class="header">
<header class="top-header">
    <div></div><centre><h1>Project Store <br></h1></centre>

        <a href="home.html">
            <button class="home-btn">Home</button>
            <button class="log">Logout</button>
        </a>

    </header>
</div>
<!-- SEARCH BAR (REAL-TIME) --> <br><br>
        <br>
    
        <p class="wel">Welcome, <?php echo $_SESSION['user_name']; ?> 👋</p>

 <CENTER>You have Ready-Made Academic Projects</CENTER>
<div class="search-box">
    <input 
        type="text" 
        id="searchInput" 
        placeholder="Search Projects..."
        onkeyup="searchProjects()">
</div>
<section class="projects">

    <div class="card">
        <h3>Online Voting System</h3>
        <p>Secure voting using web technologies</p>
        <span>₹1,500</span>
        <a href="1.html"><button>Buy now</button></a>
    </div>

    <div class="card">
        <h3>Vehicle Rental System</h3>
        <p>Rent cars & bikes online</p>
        <span>₹2,000</span>
        <a href="2.html"><button>Buy now</button></a>
    </div>

    <div class="card">
        <h3>Library Management System</h3>
        <p>Manage books and members</p>
        <span>₹1,200</span>
        <a href="3.html"><button>Buy now</button></a>
    </div>

    <div class="card">
        <h3>Hospital Management System</h3>
        <p>Patient & doctor records</p>
        <span>₹2,200</span>
        <a href="4.html"><button>Buy now</button></a>
    </div>

    <div class="card">
        <h3>Attendance Management</h3>
        <p>Student attendance system</p>
        <span>₹1,000</span>
        <a href="5.html"><button>Buy now</button></a>
    </div>

    <div class="card">
        <h3>Online Exam System</h3>
        <p>Conduct exams online</p>
        <span>₹1,800</span>
        <a href="6.html"><button>Buy now</button></a>
    </div>

    <div class="card">
        <h3>Employee Payroll System</h3>
        <p>Salary & employee records</p>
        <span>₹1,700</span>
        <a href="7.html"><button>Buy now</button></a>
    </div>

    <div class="card">
        <h3>Chat Application</h3>
        <p>Real-time messaging app</p>
        <span>₹1,600</span>
        <a href="8.html"><button>Buy now</button></a>
    </div>

    <div class="card">
        <h3>Online Job Portal</h3>
        <p>Jobs & applicant tracking</p>
        <span>₹2,400</span>
        <a href="9.html"><button>Buy now</button></a>
    </div>

    <div class="card">
        <h3>Complaint Management System</h3>
        <p>Register & track complaints</p>
        <span>₹1,300</span>
        <a href="10.html"><button>Buy now</button></a>
    </div>

    <div class="card">
        <h3>Weather Forecast App</h3>
        <p>Weather information system</p>
        <span>₹800</span>
        <a href="11.html"><button>Buy now</button></a>
    </div>

    <div class="card">
        <h3>Inventory Management</h3>
        <p>Stock & product control</p>
        <span>₹1,500</span>
        <a href="12.html"><button>Buy now</button></a>
    </div>

    <?php while($row = $result->fetch_assoc()) { ?>
<div class="card">
    <h3><?php echo $row['title']; ?></h3>
    <p><strong>Category:</strong> <?php echo $row['category']; ?></p>
    <p><?php echo $row['description']; ?></p>
    <span>₹<?php echo $row['price']; ?></span>
    <a href="project_details.php?id=<?php echo $row['id']; ?>">
    <button>Buy Now</button>
</a>
</div>
<?php } ?>

</section>

<footer>
    <p>&copy; 2025 Student Project Store</p>
</footer>

<!-- SEARCH SCRIPT -->
<script src="new page/java/search.js"></script>

</body>
</html>
