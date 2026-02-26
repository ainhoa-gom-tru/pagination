<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>AJAX pagination using PHP and MySQL Ainhoa</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        
        #add-car-btn {
            margin-bottom: 2rem;
            float: right;
        }

        #append-pagination {
            margin-bottom: 3rem;
            margin-top: 3rem;
        }

        .pagination {
            justify-content: center;
            display: flex;
            margin-top: 1rem;
        }

        .pagination li a {
            margin: 0 8px;
            padding: 0.5rem 0.75rem;
            border-radius: 4px;
            background-color: #f5f5f5;
            color: #4a4a4a;
            text-decoration: none;
        }

        .pagination .custom-active {
            background-color: #00d1b2;
            color: white;
            border-radius: 4px;
            padding: 0.5rem 0.75rem;
            margin: 0 8px;
        }

    </style>

</head>

<body>

<nav class="navbar is-primary" role="navigation" aria-label="main navigation">
  <div class="navbar-brand">
    <a class="navbar-item" href="https://phpclicks.com/ajax-pagination-php-mysql/">
      AJAX pagination using PHP and MySQL with Demo
    </a>
    <a role="button" class="navbar-burger" aria-label="menu" aria-expanded="false" data-target="navbarBasic">
      <span aria-hidden="true"></span>
      <span aria-hidden="true"></span>
      <span aria-hidden="true"></span>
    </a>
  </div>

  <div id="navbarBasic" class="navbar-menu">
    <div class="navbar-start">
    </div>
  </div>
</nav>