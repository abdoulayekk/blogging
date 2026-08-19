<?php 

require_once "connection.php";

$blog_name = $blog_content = $blog_url = "";
$blog_name_err = $blog_content_err = $blog_slug_err = $blog_added_on_err = "";


if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $blog_name = $_POST['blog_name'];
    $blog_content = $_POST['blog_content'];
   
    $sql = "INSERT INTO blogs (blog_name, blog_content, blog_url) VALUES (?, ?, ?)";

    if ($stmt = mysqli_prepare($link, $sql)) {
        
        mysqli_stmt_bind_param($stmt, "sss", $param_blog_name, $param_blog_content, $param_blog_url);
        
        $param_blog_name = $blog_name;
        $param_blog_content = $blog_content;
        $param_blog_url = strtolower(str_replace(search:"", replace:"-", subject:$blog_name));

       
        if (mysqli_stmt_execute($stmt)) {
           
            header("location: index.php");
            exit;
        } else {
            echo "Oops! Something went wrong. Error: " . mysqli_stmt_error($stmt);
        }
        
        mysqli_stmt_close($stmt);
    }
    
   
    mysqli_close($link);
}
?>





 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Management System</title>
    
    <link rel="stylesheet" href="assets/vendors/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendors/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    
    <link rel="stylesheet" href="assets/vendors/bootstrap/css/style.css">
</head>
<body>

  <nav  class="nav navbar-expand-lg navbar-light bg-light">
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
       <h5>Create Blogs</h5>
     </div>
     <div class="d-flex justify-content-center">
        <div class="col-sm-12 col-md-12 col-lg-12 ">
            <div class="card">
                <div class="card-body">
                     <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                        <div class="mb-2"> 
                        	<label class="form-label">Blog Name</label>
                            <input type="text"  class="form-control" name="blog_name" placeholder="Enter Blog Name" value="<?php $blog_name ?>">
                        </div>
                        
                        <div class="mb-2">
                        	<label class="form-label">Blog Content</label>
                             
                            <textarea class="form-control" name="blog_content" placeholder="Enter Blog Content" value ="<?php $blog_content ?>"></textarea>         
                        </div>
                      <div class="mb-2">
                        	<a href="index.php" class="btn btn-danger">Cancel</a>
                            <input type="submit"  class="btn btn-success" value="save blog">           
                        </div>
                        
                     </form>
                </div>
            </div>
        </div>
     </div>
  </div>

    <script src="assets/vendors/jquery/jquery.min.js"></script>
    <script src="assets/vendors/popper/popper.js"></script>
    <script src="assets/vendors/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/vendors/ckeditor/ckeditor.js"></script>
    <script>
    	CKEDITOR.replace("blog_content")
    </script>
    
</body>
</html>