<aside class="sidebar">
    <ul>
        <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" style="color: inherit; text-decoration: none; display: block;">
                📥 Bandeja de Entrada
            </a>
        </li>
        <li>🚫 Correo no deseado</li>
        <li>📝 Borrador</li>
        <li>📤 Elementos enviados</li>
        <li>🗑️ Elementos eliminados</li>
        <li>📁 Archivo</li>
    </ul>
</aside>