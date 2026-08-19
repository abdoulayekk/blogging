<?php 
require_once "connection.php";

$blog_name = $blog_content = $blog_url = "";
$blog_name_err = $blog_content_err = "";
$id = ""; // FIXED: Define $id globally at the top so it's always accessible to the form action

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id']) && !empty(trim($_POST['id']))) {
    
    $id = trim($_POST['id']);
    
    $input_name = trim($_POST["blog_name"]);
    if (empty($input_name)) {
        $blog_name_err = "Please enter a blog name.";
    } else {
        $blog_name = $input_name;
    }
    
    $input_content = trim($_POST["blog_content"]);
    if (empty($input_content)) {
        $blog_content_err = "Please enter the blog content.";
    } else {
        $blog_content = $input_content;
    }

    $blog_url = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $blog_name), '-'));

    if (empty($blog_name_err) && empty($blog_content_err)) {
        
        $sql = "UPDATE blogs SET blog_name=?, blog_content=?, blog_url=? WHERE id=?";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "sssi", $param_blog_name, $param_blog_content, $param_blog_url, $param_id);
            
            $param_blog_name = $blog_name;
            $param_blog_content = $blog_content;
            $param_blog_url = $blog_url;
            $param_id = $id;
            
            if (mysqli_stmt_execute($stmt)) {
                header("location: index.php");
                exit();
            } else {
                echo "Oops! Something went wrong. Error: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        }
    }
    mysqli_close($link);

} else if (isset($_GET['id']) && !empty(trim($_GET['id']))) { 

    $id = trim($_GET['id']);
    $sql = "SELECT * FROM blogs WHERE id = ?";

    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $param_id);  
        $param_id = $id;

        if (mysqli_stmt_execute($stmt)) {
           $result = mysqli_stmt_get_result($stmt);
           
           if (mysqli_num_rows($result) == 1) {
               $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
               
               $blog_name = $row["blog_name"];
               $blog_content = $row["blog_content"];
               $blog_url = $row["blog_url"];
           } else {
               header("location: index.php");
               exit();
           }
        } else {
            echo "Oops! Something went wrong. Error: " . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);
} else {
    header("location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit -- Blog Management System</title>
    
    <link rel="stylesheet" href="assets/vendors/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendors/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/vendors/bootstrap/css/style.css">
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a href="index.php" class="navbar-brand">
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
       <h5>Edit Blog</h5>
     </div>
     <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                     <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'] . '?id=' . $id); ?>" method="post">
                        
                        <div class="mb-3"> 
                            <label class="form-label fw-bold">Blog Name</label>
                            <input type="text" class="form-control" name="blog_name" placeholder="Enter Blog Name" value="<?php echo htmlspecialchars($blog_name); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Blog Content</label>
                            <textarea class="form-control" name="blog_content" id="blog_content" placeholder="Enter Blog Content"><?php echo htmlspecialchars($blog_content); ?></textarea>         
                        </div>

                        <div class="mt-4">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                            <a href="index.php" class="btn btn-outline-danger me-2">Cancel</a>
                            <button type="submit" class="btn btn-success">Save Changes</button>           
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
        CKEDITOR.replace("blog_content");
    </script>
</body>
</html>