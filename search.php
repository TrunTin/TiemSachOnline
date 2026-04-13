<?php 
session_start();
if (!isset($_GET['key']) || empty($_GET['key'])) { header("Location: index.php"); exit; }
$key = $_GET['key'];
include "db_conn.php";
include "php/func-book.php";
include "php/func-author.php";
include "php/func-category.php";
$books = search_books($conn, $key);
$authors = get_all_author($conn);
$categories = get_all_categories($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiệm sách online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/search.css">
</head>
<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
          <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Tiệm Sách Online</a>
            <div class="collapse navbar-collapse"><ul class="navbar-nav"><li class="nav-item">
              <?php if (isset($_SESSION['user_id'])) {?><a class="nav-link" href="admin.php">Admin</a>
              <?php } else { ?><a class="nav-link" href="login.php">Đăng nhập</a><?php } ?>
            </li></ul></div>
          </div>
        </nav><br>
        Kết quả tìm kiếm cho <b><?=$key?></b>

        <div class="pt-3">
            <?php if ($books == 0){ ?>
                <div class="alert alert-warning text-center p-5" role="alert">
                    Từ khóa <b>"<?=$key?>"</b> không khớp với dữ liệu nào
                </div>
            <?php } else { ?>
            <div class="pdf-list d-flex flex-wrap">
                <?php foreach ($books as $book) { ?>
                <div class="card m-1">
                    <img src="uploads/cover/<?=$book['cover']?>" class="card-img-top-custom">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?=$book['title']?></h5>
                        <p class="card-text">
                            <i><b>Tác giả: 
                                <?php foreach($authors as $author){ if ($author['id'] == $book['author_id']) { echo $author['name']; break; } } ?>
                            <br></b></i>
                            <?=$book['description']?>
                            <br><i><b>Danh mục: 
                                <?php foreach($categories as $category){ if ($category['id'] == $book['category_id']) { echo $category['name']; break; } } ?>
                            <br></b></i>
                        </p>
                        <div class="mt-auto">
                            <a href="uploads/files/<?=$book['file']?>" class="btn btn-success">Open</a>
                            <a href="uploads/files/<?=$book['file']?>" class="btn btn-primary" download="<?=$book['title']?>">Download</a>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>