<?php 
session_start();
include "db_conn.php";
include "php/func-book.php";
$books = get_all_books($conn);
include "php/func-author.php";
$authors = get_all_author($conn);
include "php/func-category.php";
$categories = get_all_categories($conn);
 ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiệm Sách Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
          <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Tiệm Sách Online</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <!-- <li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php">Tiệm sách</a></li> -->
                <!-- <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="#">About</a></li> -->
                <li class="nav-item">
                  <?php if (isset($_SESSION['user_id'])) {?>
                    <a class="nav-link" href="admin.php">Admin</a>
                  <?php }else{ ?>
                  <a class="nav-link" href="login.php">Đăng nhập</a>
                  <?php } ?>
                </li>
              </ul>
            </div>
          </div>
        </nav>
        
        <form action="search.php" method="get" style="width: 100%; max-width: 30rem">
            <div class="input-group my-5">
              <input type="text" class="form-control" name="key" placeholder="Tìm sách...">
              <button class="input-group-text btn btn-primary"><img src="img/search.png" width="20"></button>
            </div>
        </form>

        <div class="row pt-3">
            <div class="col-md-9">
                <?php if ($books == 0){ ?>
                    <div class="alert alert-warning text-center p-5">
                     <img src="img/empty.png" width="100"><br>Không có dữ liệu sách nào!
                   </div>
                <?php }else{ ?>
                <div class="pdf-list d-flex flex-wrap">
                    <?php foreach ($books as $book) { ?>
                    <div class="card m-2 d-flex flex-column h-100" style="width: 18rem;">
                        <img src="uploads/cover/<?=$book['cover']?>" class="card-img-top">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?=$book['title']?></h5>
                            <p class="card-text">
                                <i><b>Tác giả: <?php foreach($authors as $author){ if ($author['id'] == $book['author_id']) echo $author['name']; } ?><br></b></i>
                                <?php 
                                $desc = $book['description'];
                                $limit = 100;
                                if (mb_strlen($desc) > $limit) {
                                    echo mb_substr($desc, 0, $limit) . '<span class="dots">...</span><span class="more-text" style="display:none;">' . mb_substr($desc, $limit) . '</span>';
                                    echo ' <a href="javascript:void(0)" class="toggle-link" style="text-decoration:none; color: blue;">Xem thêm</a>';
                                } else { echo $desc; }
                                ?>
                                <br>
                                <i><b>Danh mục: <?php foreach($categories as $category){ if ($category['id'] == $book['category_id']) echo $category['name']; } ?><br></b></i>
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

            <div class="col-md-3">
                <div class="list-group">
                    <a href="#" class="list-group-item list-group-item-action active">Danh mục</a>
                    <?php foreach ($categories as $category) {?>
                       <a href="category.php?id=<?=$category['id']?>" class="list-group-item list-group-item-action"><?=$category['name']?></a>
                    <?php } ?>
                </div>
                <div class="list-group mt-5">
                    <a href="#" class="list-group-item list-group-item-action active">Tác giả</a>
                    <?php foreach ($authors as $author) {?>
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