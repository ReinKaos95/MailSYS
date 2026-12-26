<?php require_once ROOT_PATH . 'App/Config/define.php'; ?>
<?php include ROOT_PATH . 'Views/Layouts/main.php'; ?>

<div class="card-auth" style="max-width: 900px; width: 95%; margin: 40px auto; padding: 28px;">
    
    <div class="window-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Gestión de Usuarios</h2>
        <a href="index.php?action=config&tab=usuarios" style="color: var(--primary); text-decoration: none; font-size: 14px; font-weight: 500;">
            ← Volver a Configuración
        </a>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'user_updated'): ?>
        <div class="alert-success" style="margin-bottom: 16px;">
            Estado del usuario modificado con éxito.
        </div>
    <?php endif; ?>

    <div style="border: 1px solid var(--border); border-radius: var(--radius-sm); overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Correo</th>
                    <th>Nombre</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th style="text-align: center;">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($listaUsuarios) && is_array($listaUsuarios)): ?>
                    <?php foreach ($listaUsuarios as $u): ?>
                        <tr>
                            <td><?php echo $u['id']; ?></td>
                            <td><?php echo htmlspecialchars($u['correo']); ?></td>
                            <td><?php echo htmlspecialchars($u['nombre'] ?? 'Sin asignar'); ?></td>
                            <td>
                                <span class="user-badge" style="<?php echo $u['rol_nombre'] === 'superadmin' ? 'background: #fef3c7; color: #92400e;' : ''; ?>">
                                    <?php echo strtoupper($u['rol_nombre']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if (($u['estado'] ?? 'activo') === 'activo'): ?>
                                    <span style="color: #166534; background: #dcfce7; padding: 3px 8px; border-radius: var(--radius-sm); font-size: 12px; font-weight: 600;">
                                        Activo
                                    </span>
                                <?php else: ?>
                                    <span style="color: #991b1b; background: #fee2e2; padding: 3px 8px; border-radius: var(--radius-sm); font-size: 12px; font-weight: 600;">
                                        Suspendido
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: center;">
                                <?php if ($u['rol_nombre'] !== 'superadmin' && $u['id'] != $_SESSION['user_id']): ?>
                                    <?php if (($u['estado'] ?? 'activo') === 'activo'): ?>
                                        <a href="index.php?action=toggleUserStatus&id=<?php echo $u['id']; ?>&from=admin" 
                                           onclick="return confirm('¿Seguro que deseas suspender a este usuario? No podrá iniciar sesión.');">
                                            <button type="button" style="margin: 0; padding: 5px 10px; font-size: 12px; background: #dc2626; width: auto;">
                                                Suspender
                                            </button>
                                        </a>
                                    <?php else: ?>
                                        <a href="index.php?action=toggleUserStatus&id=<?php echo $u['id']; ?>&from=admin"
                                           onclick="return confirm('¿Deseas reactivar la cuenta de este usuario?');">
                                            <button type="button" style="margin: 0; padding: 5px 10px; font-size: 12px; background: #16a34a; width: auto;">
                                                Reactivar
                                            </button>
                                        </a>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span style="color: var(--text-muted); font-size: 12px;">Protegido</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 18px; color: var(--text-muted);">
                            No hay usuarios registrados.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>