<header class="navbar">
    <h1>MailSYS</h1>
    <ul>
        <li onclick="toggleCalendarModal(true)">📅 Agenda</li>
        <li><a href="index.php?action=config" style="color: inherit; text-decoration: none;">⚙️ Configuración</a></li>
        <li>
            <button type="button" id="themeToggleBtn" class="theme-toggle-btn" onclick="cycleTheme()" title="Tema: Automático" aria-label="Cambiar tema de apariencia">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="5" />
                    <path d="M12 7a5 5 0 0 0 0 10Z" fill="currentColor" stroke="none" />
                    <line x1="12" y1="2" x2="12" y2="4" />
                    <line x1="12" y1="20" x2="12" y2="22" />
                    <line x1="2" y1="12" x2="4" y2="12" />
                    <line x1="20" y1="12" x2="22" y2="12" />
                    <line x1="4.93" y1="4.93" x2="6.34" y2="6.34" />
                    <line x1="17.66" y1="17.66" x2="19.07" y2="19.07" />
                    <line x1="4.93" y1="19.07" x2="6.34" y2="17.66" />
                    <line x1="17.66" y1="6.34" x2="19.07" y2="4.93" />
                </svg>
            </button>
        </li>
        <li class="user-badge">
            <a href="index.php?action=profile" style="color: inherit; text-decoration: none;">
                👤 <?php echo htmlspecialchars($_SESSION['user_name'] ?? $_SESSION['user_email'] ?? 'Usuario'); ?>
            </a>
        </li>
        <li>
            <a href="index.php?action=logout" style="color: #dc2626; text-decoration: none; font-weight: 600;">Cerrar Sesión</a>
        </li>
    </ul>
</header>