
<?php $p = $_GET ['p'] ?? ''; ?>
<nav class="navbar navbar-expand-lg" data-bs-theme="dark">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link <?php if ($p =='inicio') echo 'active';?>" aria-current="page" href="index.php?p=inicio">Início</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if ($p=='sobre-nos') echo 'active';?>" href="index.php?p=sobre-nos">Sobre nós</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if ($p=='produtos') echo 'active';?>" href="index.php?p=produtos">Produtos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if ($p=='promocoes') echo 'active';?>" href="index.php?p=promocoes">Promoções</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if ($p=='contactos') echo 'active';?>" href="index.php?p=contactos">Contactos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php if ($p=='criarP') echo 'active';?>" href="index.php?p=criarP">Criar pagina</a>
                        </li>
                    </ul>
                    <form class="d-flex" role="search">
                        <input class="form-control me-2" type="search" placeholder="O que estás à procura?"
                            aria-label="Search" />
                        <button class="btn" type="submit"><i class="bi bi-search"></i></button>
                    </form>
                </div>
            </div>
        </nav>
        