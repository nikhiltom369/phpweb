<!DOCTYPE html>
<html lang="en">
<head>
        <style type="text/css">
            h5{
                color: blue;
            }
            .p1{
                text-align: justify;
            }
            .team-section {
                padding: 60px 0;
                background-color: #f8f9fa;
            }
            .team-member {
                margin-bottom: 30px;
                text-align: center;
            }
            .project-info {
                margin-bottom: 40px;
                padding: 20px;
                background-color: white;
                border-radius: 5px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }
        </style>
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>About us | Life Style Store</title>

        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
        <script src="js/jquery.js"></script>
        <script src="js/bootstrap.min.js"></script>
    </head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="project-info">
            <h2 class="text-center mb-4">Web Programming Project</h2>
            <p class="p1">
                This e-commerce website is developed as part of our Web Programming course project. 
                It demonstrates the implementation of various web technologies including PHP, MySQL, 
                Bootstrap, and JavaScript to create a fully functional online shopping platform.
            </p>
        </div>

        <div class="team-section">
            <h3 class="text-center mb-4">Our Team</h3>
            <div class="row">
                <div class="col-md-4 team-member">
                    <h5>Aswin MS</h5>
                    <p>B.Tech CSE Final Year</p>

                </div>
                <div class="col-md-4 team-member">
                    <h5>Alan Joy</h5>
                    <p>B.Tech CSE Final Year</p>

                </div>
                <div class="col-md-4 team-member">
                    <h5>Nikhil Tom</h5>
                    <p>B.Tech CSE Final Year</p>

                </div>
            </div>
        </div>

        <div class="project-info">
            <h4>Project Features</h4>
            <ul>
                <li>User Authentication System</li>
                <li>Product Catalog Management</li>
                <li>Shopping Cart Functionality</li>
                <li>Order Processing System</li>
                <li>Responsive Design</li>
                <li>Secure Database Operations</li>
            </ul>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>