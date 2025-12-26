<div class="container">
    <div class="d-flex gap-3 mb-4" style="justify-content: space-between; align-items: center;">
        <h1 class="section-title" style="margin: 0;">Manage Users</h1>
        <a href="/admin" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <!-- User Stats Summary -->
    <div class="stats-grid mb-4" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <div class="card card-body text-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <h3 style="font-size: 2rem; margin-bottom: 0.25rem; color: white;"><?= count($users) ?></h3>
            <p style="margin: 0; opacity: 0.9;">Total Users</p>
        </div>
        <div class="card card-body text-center" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
            <h3 style="font-size: 2rem; margin-bottom: 0.25rem; color: white;">
                <?= count(array_filter($users, fn($u) => $u['is_admin'] === 'admin')) ?>
            </h3>
            <p style="margin: 0; opacity: 0.9;">Administrators</p>
        </div>
        <div class="card card-body text-center" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white;">
            <h3 style="font-size: 2rem; margin-bottom: 0.25rem; color: white;">
                <?= count(array_filter($users, fn($u) => $u['rating_count'] > 0)) ?>
            </h3>
            <p style="margin: 0; opacity: 0.9;">Active Raters</p>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border-color);">
                        <th style="padding: 1rem; text-align: left; font-size: 0.875rem; color: var(--text-secondary);">User</th>
                        <th style="padding: 1rem; text-align: left; font-size: 0.875rem; color: var(--text-secondary);">Email</th>
                        <th style="padding: 1rem; text-align: center; font-size: 0.875rem; color: var(--text-secondary);">Role</th>
                        <th style="padding: 1rem; text-align: center; font-size: 0.875rem; color: var(--text-secondary);">Ratings</th>
                        <th style="padding: 1rem; text-align: center; font-size: 0.875rem; color: var(--text-secondary);">Reviews</th>
                        <th style="padding: 1rem; text-align: left; font-size: 0.875rem; color: var(--text-secondary);">Joined</th>
                        <th style="padding: 1rem; text-align: center; font-size: 0.875rem; color: var(--text-secondary);">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="7" style="padding: 2rem; text-align: center;" class="text-muted">
                                No users found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr style="border-bottom: 1px solid var(--border-color);" data-user-id="<?= $user['id'] ?>">
                                <td style="padding: 1rem;">
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div class="avatar-placeholder" style="width: 32px; height: 32px; font-size: 0.875rem;">
                                            <?= strtoupper(substr($user['username'], 0, 1)) ?>
                                        </div>
                                        <a href="/users/<?= e($user['username']) ?>" style="font-weight: 600; text-decoration: none;">
                                            <?= e($user['username']) ?>
                                        </a>
                                    </div>
                                </td>
                                <td style="padding: 1rem; color: var(--text-secondary);">
                                    <?= e($user['email']) ?>
                                </td>
                                <td style="padding: 1rem; text-align: center;">
                                    <?php if ($user['is_admin'] === 'admin'): ?>
                                        <span class="badge" style="background: var(--primary-color); color: white; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem;">
                                            Admin
                                        </span>
                                    <?php else: ?>
                                        <span class="badge" style="background: var(--bg-secondary); color: var(--text-secondary); padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem;">
                                            User
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 1rem; text-align: center; font-weight: 600;">
                                    <?= number_format($user['rating_count']) ?>
                                </td>
                                <td style="padding: 1rem; text-align: center; color: var(--text-secondary);">
                                    <?= number_format($user['review_count']) ?>
                                </td>
                                <td style="padding: 1rem; font-size: 0.875rem; color: var(--text-secondary);">
                                    <?= timeAgo($user['created_at']) ?>
                                </td>
                                <td style="padding: 1rem; text-align: center;">
                                    <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                        <button
                                            onclick="toggleAdmin(<?= $user['id'] ?>, <?= $user['is_admin'] === 'admin' ? 'true' : 'false' ?>)"
                                            class="btn btn-sm"
                                            style="padding: 0.375rem 0.75rem; font-size: 0.75rem; <?= $user['is_admin'] === 'admin' ? 'background: var(--bg-secondary);' : 'background: var(--primary-color); color: white;' ?>"
                                            <?= $currentUser['id'] == $user['id'] ? 'disabled title="Cannot modify your own role"' : '' ?>
                                        >
                                            <?= $user['is_admin'] === 'admin' ? 'Remove Admin' : 'Make Admin' ?>
                                        </button>
                                        <button
                                            onclick="deleteUser(<?= $user['id'] ?>, '<?= e($user['username']) ?>')"
                                            class="btn btn-sm"
                                            style="padding: 0.375rem 0.75rem; font-size: 0.75rem; background: #dc2626; color: white;"
                                            <?= $currentUser['id'] == $user['id'] ? 'disabled title="Cannot delete yourself"' : '' ?>
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
async function toggleAdmin(userId, isCurrentlyAdmin) {
    if (!confirm(isCurrentlyAdmin ? 'Remove admin privileges from this user?' : 'Grant admin privileges to this user?')) {
        return;
    }

    try {
        const response = await fetch(`/admin/users/${userId}/make-admin`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const data = await response.json();

        if (data.success) {
            window.location.reload();
        } else {
            alert(data.message || 'Failed to update user role');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('An error occurred while updating user role');
    }
}

async function deleteUser(userId, username) {
    if (!confirm(`Are you sure you want to delete user "${username}"?\n\nThis will permanently delete:\n- All their ratings and reviews\n- Their watchlists\n- All related data\n\nThis action cannot be undone!`)) {
        return;
    }

    try {
        const response = await fetch(`/admin/users/${userId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const data = await response.json();

        if (data.success) {
            // Remove the row from the table with animation
            const row = document.querySelector(`tr[data-user-id="${userId}"]`);
            if (row) {
                row.style.transition = 'opacity 0.3s';
                row.style.opacity = '0';
                setTimeout(() => {
                    row.remove();
                    alert(data.message || 'User deleted successfully');
                }, 300);
            } else {
                window.location.reload();
            }
        } else {
            alert(data.message || 'Failed to delete user');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('An error occurred while deleting user');
    }
}
</script>
