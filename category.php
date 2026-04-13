<?php 
session_start();
if (!isset($_GET['id'])) { header("Location: index.php"); exit; }
$id = $_GET['id'];
include "db_conn.php";
include "php/func-book.php";
include "php/func-author.php";
include "php/func-category.php";
$books = get_books_by_category($conn, $id);
$authors = get_all_author($conn);
$categories = get_all_categories($conn);
$current_category = get_category($conn, $id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$current_category['name']?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/category.css">
</head>
<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
          <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Tiệm Sách Online</a>
            <div class="collapse navbar-collapse"><ul class="navbar-nav">
                <li class="nav-item">
                  <?php if (isset($_SESSION['user_id'])) {?><a class="nav-link" href="admin.php">Admin</a>
                  <?php } else { ?><a class="nav-link" href="login.php">Đăng nhập</a><?php } ?>
                </li>
            </ul></div>
          </div>
        </nav>

        <h1 class="display-4 p-3 fs-3"> 
            <a href="index.php" class="nd"><img src="img/back-arrow.PNG" width="35"></a>
            <?=$current_category['name']?>
        </h1>

        <div class="d-flex pt-3">
            <div class="pdf-list d-flex flex-wrap flex-grow-1">
                <?php if ($books == 0){ ?>
                    <div class="alert alert-warning text-center p-5" role="alert">
                        <img src="img/empty.png" width="100"><br>Không có sách nào trong danh mục này!
                    </div>
                <?php } else { 
                    foreach ($books as $book) { ?>
                    <div class="card m-1">
                        <img src="uploads/cover/<?=$book['cover']?>" class="card-img-top-custom">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?=$book['title']?></h5>
                            <p class="card-text">
                                <i><b>Tác giả: <?php foreach($authors as $author){ if ($author['id'] == $book['author_id']) { echo $author['name']; break; } } ?>
                                <br></b></i>
                                
                                <?php 
                                    $desc = $book['description'];
                                    $limit = 100; // Số ký tự hiển thị ban đầu
                                    if (strlen($desc) > $limit) {
                                        echo substr($desc, 0, $limit) . '<span class="dots">...</span><span class="more-text" style="display:none;">' . substr($desc, $limit) . '</span> <a href="javascript:void(0)" class="toggle-link text-decoration-none">Xem thêm</a>';
                                    } else {
                                        echo $desc;
                                    }
                                ?>
                                <br><i><b>Danh mục: <?php foreach($categories as $category){ if ($category['id'] == $book['category_id']) { echo $category['name']; break; } } ?>
                                <br></b></i>
                            </p>
                            <div class="mt-auto">
                                <a href="uploads/files/<?=$book['file']?>" class="btn btn-success">Open</a>
                                <a href="uploads/files/<?=$book['file']?>" class="btn btn-primary" download="<?=$book['title']?>">Download</a>
                            </div>
                        </div>
                    </div>
                <?php } } ?>
            </div>

            <div class="category">
                <div class="list-group">
                    <a href="#" class="list-group-item list-group-item-action active">Danh mục</a>
                    <?php foreach ($categories as $category ) { ?>
                        <a href="category.php?id=<?=$category['id']?>" class="list-group-item list-group-item-action"><?=$category['name']?></a>
                    <?php } ?>
                </div>

                <div class="list-group mt-5">
                    <a href="#" class="list-group-item list-group-item-action active">Tác giả</a>
                    <?php foreach ($authors as $author ) { ?>
                        <a href="author.php?id=<?=$author['id']?>" class="list-group-item list-group-item-action"><?=$author['name']?></a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('toggle-link')) {
                const link = e.target;
                const parent = link.parentElement;
                const moreText = parent.querySelector('.more-text');
                const dots = parent.querySelector('.dots');
                
                if (moreText.style.display === 'none') {
                    moreText.style.display = 'inline';
                    dots.style.display = 'none';
                    link.textContent = ' Thu gọn';
                } else {
                    moreText.style.display = 'none';
                    dots.style.display = 'inline';
                    link.textContent = ' Xem thêm';
                }
            }
        });
    </script>
</body>
</html>