<?php  
session_start();

# If the admin is logged in
if (isset($_SESSION['user_id']) && isset($_SESSION['user_email'])) {

    # Database Connection File
    include "db_conn.php";
    # Book helper function
    include "php/func-book.php";
    $books = get_all_books($conn);
    # author helper function
    include "php/func-author.php";
    $authors = get_all_author($conn);
    # Category helper function
    include "php/func-category.php";
    $categories = get_all_categories($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
          <div class="container-fluid">
            <a class="navbar-brand" href="admin.php">Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">Tiệm Sách</a></li>
                <li class="nav-item"><a class="nav-link" href="add-book.php">Thêm sách</a></li>
                <li class="nav-item"><a class="nav-link" href="add-category.php">Thêm danh mục</a></li>
                <li class="nav-item"><a class="nav-link" href="add-author.php">Thêm tác giả</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Đăng xuất</a></li>
              </ul>
            </div>
          </div>
        </nav>

        <form action="search.php" method="get" style="width: 100%; max-width: 30rem">
            <div class="input-group my-5">
              <input type="text" class="form-control" name="key" placeholder="Tìm sách...">
              <button class="input-group-text btn btn-primary" id="basic-addon2"><img src="img/search.png" width="20"></button>
            </div>
        </form>

        <?php if (isset($_GET['error'])) { ?>
            <div class="alert alert-danger" role="alert"><?=htmlspecialchars($_GET['error']); ?></div>
        <?php } ?>
        <?php if (isset($_GET['success'])) { ?>
            <div class="alert alert-success" role="alert"><?=htmlspecialchars($_GET['success']); ?></div>
        <?php } ?>

        <div class="row">
            <div class="col-md-12">
                <h4>Tất cả sách</h4>
                <div class="table-responsive">
                    <table class="table table-bordered shadow">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Tiêu đề</th>
                                <th>Tác giả</th>
                                <th>Mô tả</th>
                                <th>Danh mục</th>
                                <th style="width: 180px;">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php 
                          if ($books != 0) {
                              $i = 0;
                              foreach ($books as $book) { $i++;
                          ?>
                          <tr>
                            <td><?=$i?></td>
                            <td>
                                <img width="100" src="uploads/cover/<?=$book['cover']?>">
                                <a class="link-dark d-block text-center" href="uploads/files/<?=$book['file']?>"><?=$book['title']?></a>
                            </td>
                            <td>
                                <?php foreach ($authors as $author) { if ($author['id'] == $book['author_id']) echo $author['name']; } ?>
                            </td>
                            <td><?=$book['description']?></td>
                            <td>
                                <?php foreach ($categories as $category) { if ($category['id'] == $book['category_id']) echo $category['name']; } ?>
                            </td>
                            <td>
                                <a href="edit-book.php?id=<?=$book['id']?>" class="btn btn-warning">Edit</a>
                                <a href="php/delete-book.php?id=<?=$book['id']?>" class="btn btn-danger">Delete</a>
                            </td>
                          </tr>
                          <?php }} ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-12">
                <h4>Tất cả danh mục</h4>
                <div class="table-responsive">
                    <table class="table table-bordered shadow">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Tên danh mục</th>
                                <th style="width: 180px;">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if ($categories != 0) {
                                $j = 0;
                                foreach ($categories as $category) { $j++; 
                            ?>
                            <tr>
                                <td><?=$j?></td>
                                <td><?=$category['name']?></td>
                                <td>
                                    <a href="edit-category.php?id=<?=$category['id']?>" class="btn btn-warning">Edit</a>
                                    <a href="php/delete-category.php?id=<?=$category['id']?>" class="btn btn-danger">Delete</a>
                                </td>
                            </tr>
                            <?php }} ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-12">
                <h4>Tất cả tác giả</h4>
                <div class="table-responsive">
                    <table class="table table-bordered shadow">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Tên tác giả</th>
                                <th style="width: 180px;">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if ($authors != 0) {
                                $k = 0;
                                foreach ($authors as $author) { $k++; 
                            ?>
                            <tr>
                                <td><?=$k?></td>
                                <td><?=$author['name']?></td>
                                <td>
                                    <a href="edit-author.php?id=<?=$author['id']?>" class="btn btn-warning">Edit</a>
                                    <a href="php/delete-author.php?id=<?=$author['id']?>" class="btn btn-danger">Delete</a>
                                </td>
                            </tr>
                            <?php }} ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php } else {
  header("Location: login.php");
  exit;
} ?>