<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ToDo App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>
<body>
    
    <!-- Header Start -->
    <header>

    <nav class="navbar navbar-expand-lg bg-dark">
  <div class="container">
    <strong><a class="navbar-brand text-light" href="#">TODO APP</a></strong>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav m-auto">
        <li class="nav-item">
          <a class="nav-link active text-light" aria-current="page" href="index.php">Add Todo</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active text-light" aria-current="page" href="AllTodo.php">All Todo</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

    </header>

    <?php
      session_start();
    ?>
    <!-- Header End -->