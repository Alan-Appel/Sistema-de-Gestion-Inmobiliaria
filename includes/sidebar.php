<aside class="sidebar">
            <div class="sidebar-header">
                <h2>Panel Pro</h2>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <!-- Usamos la constante BASE_URL para crear enlaces robustos -->
                    <li class="<?php echo (empty($opcion) || $opcion == 'inicio') ? 'active' : ''; ?>"><a href="<?php echo BASE_URL; ?>index.php"><i class="fas fa-home"></i> Inicio</a></li>
                    <li class="<?php echo ($opcion == 'propiedades') ? 'active' : ''; ?>"><a href="<?php echo BASE_URL; ?>index.php?opcion=propiedades"><i class="fas fa-building"></i> Propiedades</a></li>
                    <li class="<?php echo ($opcion == 'vendedores') ? 'active' : ''; ?>"><a href="<?php echo BASE_URL; ?>index.php?opcion=vendedores"><i class="fas fa-user-tie"></i> Vendedores</a></li>
                    <li class="<?php echo ($opcion == 'compradores') ? 'active' : ''; ?>"><a href="<?php echo BASE_URL; ?>index.php?opcion=compradores"><i class="fas fa-users"></i> Compradores</a></li>
                    <li class="<?php echo ($opcion == 'historialDeTransacciones') ? 'active' : ''; ?>"><a href="<?php echo BASE_URL; ?>index.php?opcion=historialDeTransacciones"><i class="fas fa-history"></i> Transacciones</a></li>
                    <li><a href="<?php echo BASE_URL; ?>logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
                </ul>
            </nav>
        </aside>

        