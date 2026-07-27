<nav class="navbar navbar-expand-lg bg-body-tertiary shadow">
    <div class="container-fluid">
        <a class="navbar-brand" href="../admin.php">
          <img src="/images/brand.jpg" width="50" height="50" class="d-inline-block me-2 rounded-circle">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <form class="d-flex w-50" role="search">
              <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
              <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Manage
                </a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="user-management.php">User management</a></li>
                  <li><a class="dropdown-item" href="order-management.php">Order management</a></li>
                  <li><a class="dropdown-item" href="product-management.php">Product management</a></li>
                </ul>
              </li>
              <li class="nav-item">
                      <a class="nav-link" href="../logout.php">Logout</a>
              </li>
            </ul>
        </div>
    </div>
</nav>