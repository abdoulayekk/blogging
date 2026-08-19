<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Management System</title>
    
    <link rel="stylesheet" href="assets/vendors/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendors/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/vendors/bootstrap/css/style.css">
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-light bg-light">
  	<div class="container-fluid">
  		<a href="#" class="navbar-brand">
           <img src="assets/img/logo/logo.png" class="img-fluid" alt="logo" width="30">
  		</a>
  		<button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbar">
            <i class="bi bi-list"></i> 
        </button>
        <div class="collapse navbar-collapse" id="navbar">
            <div class="navbar-nav ms-auto">Blogs</div>
        </div>
  	</div>
  </nav>

  <div class="container p-5">

     <div class="mb-3">
       <a href="create.php" class="btn btn-outline-primary">Add Blogs</a>
     </div>
     
     <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                      <table class="table table-striped align-middle">	
                          <thead>
                           	<tr>
                                <th style="width: 5%">#</th>
                                <th style="width: 30%">Title</th>
                                <th style="width: 30%">Slug</th>
                                <th style="width: 20%">Added On</th>
                                <th style="width: 15%; text-align: center;">Action</th>
                            </tr>
                           </thead>
                           <tbody>
                              <?php 
                                 require_once "connection.php";
                                 $sql = "SELECT * FROM blogs ORDER BY id DESC"; // Sorted newest first
                                 if ($result = mysqli_query($link, $sql)) {
                                 	if (mysqli_num_rows($result) > 0) {
                                 		while ($row = mysqli_fetch_array($result)) {
                                 			echo "<tr>";
                                            echo "<td><strong>" . $row['id'] . "</strong></td>";
                                            echo "<td>" . htmlspecialchars($row['blog_name']) . "</td>";
                                            echo "<td><code>" . htmlspecialchars($row['blog_url']) . "</code></td>";
                                            echo "<td>" .date( "d-m-y",timestamp:strtotime(datetime:$row['blog_added_on'] )) . "</td>";
                                            // Added placeholder Action buttons matching your header
                                            echo "<td class='text-center'>";
                                            echo "  <a href='edit.php?id=" . $row['id'] . "' class='btn btn-sm btn-outline-secondary me-1'><i class='bi bi-pencil'></i></a>";
                                            echo "  <a href='delete.php?id=" . $row['id'] . "' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Are you sure?\")'><i class='bi bi-trash'></i></a>";
                                            echo "</td>";
                                 			echo "</tr>";
                                 		}
                                 	} else {
                                        echo "<tr><td colspan='5' class='text-center text-muted'>No blogs found.</td></tr>";
                                    }
                                 }
                               ?>
                           </tbody>
                     </table> 
                </div>
            </div>
        </div>
     </div>
  </div>

    <script src="assets/vendors/jquery/jquery.min.js"></script>
    <script src="assets/vendors/popper/popper.js"></script>
    <script src="assets/vendors/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/vendors/ckeditor/ckeditor.js"></script>
    
</body>
</html>