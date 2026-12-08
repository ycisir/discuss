<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
    <div class="container">
        <a class="navbar-brand navbar-brand-logo fw-bold" href="./index.php">
            <img src="./public/assets/discussLogo.png" /> Discuss <small class="text-muted fw-light">Online</small>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <div class="mx-auto my-2 my-lg-0">
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search Questions" aria-label="Search"/>
                    <button class="btn btn-sm btn-outline-success" type="submit">Search</button>
                </form>
            </div>

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" aria-disabled="true">Category</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-disabled="true">Latest Questions</a>
                </li>

                <? if(!$user): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="?login=true">Login</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="?register=true">Register</a>
                    </li>
                <? else: ?>
                    <li class="nav-item">
                        <a class="nav-link" aria-disabled="true" href="?ask=true">Ask questions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./server/requests.php?logout=true">Logout</a>
                    </li>
                <? endif; ?>
            </ul>

            <?= isset($user['name']) ?? ''; ?>
        </div>
    </div>
</nav>