<?php 
// Start session and include configuration
session_start();
include("config.php");

// Validate and sanitize the 'pid' request parameter
$id = filter_input(INPUT_GET, 'pid', FILTER_VALIDATE_INT);
if (!$id) {
    die("Invalid property ID");
}

// Prepare and execute the SQL query
$stmt = $con->prepare("SELECT property.*, user.* FROM property JOIN user ON property.uid = user.uid WHERE pid = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

// Check if any property was found
if ($row = $result->fetch_assoc()) {
    // Property data will be displayed below
} else {
    echo "<p>Property not found.</p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Real Estate PHP">
    <link rel="shortcut icon" href="images/favicon.ico">

    <!-- Fonts & CSS Links -->
    <link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <!-- Title -->
    <title>CASA : Feels Like Home</title>
</head>

<body>
    <div id="page-wrapper">
        <div class="row">
            <!-- Header -->
            <?php include("include/sheader.php"); ?>
            
            <!-- Banner -->
            <div class="banner-full-row page-banner" style="background-image:url('images/breadcromb.jpg');">
                <div class="container">
                    <h2 class="page-name text-white text-uppercase mt-1 mb-0"><b>Hostel/PG Detail</b></h2>
                    <nav aria-label="breadcrumb" class="float-md-right">
                        <ol class="breadcrumb bg-transparent m-0 p-0">
                            <li class="breadcrumb-item text-white"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Hostel/PG Detail</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <!-- Property Details -->
            <div class="full-row">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card my-4">
                                <div class="card-body">
                                    <div id="property-carousel" class="carousel slide" data-ride="carousel">
                                        <div class="carousel-inner">
                                            <div class="carousel-item active">
                                                <img src="admin/property/<?php echo htmlspecialchars($row['pimage'], ENT_QUOTES, 'UTF-8'); ?>" class="d-block w-100" alt="Property Image">
                                            </div>
                                            <div class="carousel-item">
                                                <img src="admin/property/<?php echo htmlspecialchars($row['pimage2'], ENT_QUOTES, 'UTF-8'); ?>" class="d-block w-100" alt="Property Image">
                                            </div>
                                        </div>
                                        <a class="carousel-control-prev" href="#property-carousel" role="button" data-slide="prev">
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                            <span class="sr-only">Previous</span>
                                        </a>
                                        <a class="carousel-control-next" href="#property-carousel" role="button" data-slide="next">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                            <span class="sr-only">Next</span>
                                        </a>
                                    </div>
                                        
                                    <h5 class="my-3 text-success"><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></h5>
                                    <p><strong>Description:</strong> <?php echo htmlspecialchars($row['pcontent'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    
                                    <!-- Property Summary -->
                                    <h5 class="mt-4 mb-3 text-secondary">Hostel/PG Summary</h5>
                                    <ul class="list-group">
                                        <li class="list-group-item"><strong>BHK:</strong> <?php echo htmlspecialchars($row['bhk'], ENT_QUOTES, 'UTF-8'); ?></li>
                                        <li class="list-group-item"><strong>Property Type:</strong> <?php echo htmlspecialchars($row['type'], ENT_QUOTES, 'UTF-8'); ?></li>
                                        <li class="list-group-item"><strong>City:</strong> <?php echo htmlspecialchars($row['city'], ENT_QUOTES, 'UTF-8'); ?></li>
                                        <li class="list-group-item"><strong>State:</strong> <?php echo htmlspecialchars($row['state'], ENT_QUOTES, 'UTF-8'); ?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Sidebar -->
                        <div class="sidebar-widget mt-5">
                            <h4 class="double-down-line-left text-secondary position-relative pb-4 mb-4">Recently Added Hostel/PG</h4>
                            <ul class="property_list_widget">
							
								<?php 
								$query=mysqli_query($con,"SELECT * FROM `property` ORDER BY date DESC LIMIT 6");
										while($row=mysqli_fetch_array($query))
										{
								?>
                                <li> <img src="admin/property/<?php echo $row['11'];?>" alt="pimage">
                                    <h6 class="text-secondary hover-text-success text-capitalize"><a href="propertydetail.php?pid=<?php echo $row['0'];?>"><?php echo $row['1'];?></a></h6>
                                    <span class="font-14"><i class="fas fa-map-marker-alt icon-success icon-small"></i> <?php echo $row['7'];?></span>
                                    
                                </li>
                                <?php } ?>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <?php include("include/footer.php"); ?>
        </div>
    </div>

    <!-- JS Links -->
    <script src="js/jquery.min.js"></script> 
    <script src="js/popper.min.js"></script> 
    <script src="js/bootstrap.min.js"></script> 
    <script src="js/custom.js"></script>
</body>
</html>
