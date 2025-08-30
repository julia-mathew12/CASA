<header id="header" class="transparent-header-modern fixed-header-bg-white w-100">
    <div class="top-header bg-secondary">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="top-contact float-right">
                        <ul class="list-text-white d-table">
                            <li><i class="fas fa-user text-success mr-1"></i>
                                <?php if (isset($_SESSION['email'])) { ?>
                                    <a href="logout.php">Logout</a>&nbsp;&nbsp;<?php } else { ?>
                                    <a href="middle.php">Login</a>&nbsp;&nbsp;| 
                                <?php } ?>
                            </li>
                            <li><i class="fas fa-user-plus text-success mr-1"></i>
                                <a href="middlereg.php">Register</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="main-nav secondary-nav hover-success-nav py-2">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav class="navbar navbar-expand-lg navbar-light p-0">
                        <a class="navbar-brand position-relative" href="sindex.php">
                            <img class="nav-logo" src="images/logo/pp.png" alt="">
                        </a>
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav mr-auto">
                                <li class="nav-item dropdown">
                                    <a class="nav-link" href="sindex.php" role="button" aria-haspopup="true" aria-expanded="false">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="contact.php">Contact</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="property.php">Hostels/PG</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="feedback.php">Feedback</a>
                                </li>

                                <?php if (isset($_SESSION['email'])) { ?>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">My Account</a>
                                        <ul class="dropdown-menu">
                                            <li class="nav-item">
                                                <a class="nav-link" href="sprofile.php">Profile</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="viewbooking.php">My Requests</a>
                                            </li>
                                           
                                       
                                            <li class="nav-item">
                                                <a class="nav-link" href="logout.php">Logout</a>
                                            </li>
                                        </ul>
                                    </li>
                                <?php }  ?>
                                    
                               
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
