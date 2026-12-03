<section class="audit-page">
    <header class="audit-page-header">
        <div class="audit-page-heading">
            <span class="audit-eyebrow">ACTIVITY HISTORY</span>
            <h2>Recent activity</h2>
            <p>Review actions by your team and buyers across this store.</p>
        </div>
        <div class="audit-total">
            <span class="audit-total-icon" aria-hidden="true">A</span>
            <span><strong><?= $totalAuditLogs ?></strong><small><?= $totalAuditLogs === 1 ? 'activity' : 'activities' ?></small></span>
        </div>
    </header>

    <?php if ($auditLogs === []): ?>
        <div class="audit-empty">
            <span class="audit-empty-icon" aria-hidden="true">◷</span>
            <strong>No activity yet</strong>
            <p>Store actions will appear here as they happen.</p>
        </div>
    <?php else: ?>
        <div class="audit-table-wrap">
            <table class="audit-table" aria-label="Store audit log">
                <thead>
                    <tr>
                        <th scope="col">User</th>
                        <th scope="col">Entity ID</th>
                        <th scope="col">Action</th>
                        <th scope="col">Type</th>
                        <th scope="col">Environment</th>
                        <th scope="col">Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($auditLogs as $log): ?>
                        <?php
                        $actorName = (string) $log['actor_name'];
                        $actorRole = (string) $log['actor_role'];
                        $createdAt = new DateTimeImmutable($log['created_at']);
                        $action = (string) $log['action'];
                        $actionClass = 'other';
                        if (preg_match('/delete|failed|unpublish/', $action) === 1) {
                            $actionClass = 'danger';
                        } elseif (preg_match('/update|logout/', $action) === 1) {
                            $actionClass = 'update';
                        } elseif (preg_match('/create|register|verify|login|publish/', $action) === 1) {
                            $actionClass = 'success';
                        }
                        $summary = (string) $log['summary'];
                        if ($log['related_buyer_id'] !== null && $log['related_buyer_code'] !== null) {
                            $summary = str_replace(
                                'buyer ID ' . (int) $log['related_buyer_id'] . '.',
                                'buyer ID ' . $log['related_buyer_code'] . '.',
                                $summary
                            );
                        }
                        $entityType = $log['entity_type'] === null
                            ? 'General'
                            : ucwords(str_replace('_', ' ', (string) $log['entity_type']));
                        ?>
                        <tr>
                            <td>
                                <div class="audit-user">
                                    <span class="audit-avatar <?= $actorRole === 'buyer' ? 'buyer' : 'seller' ?>" aria-hidden="true"><?= h(mb_strtoupper(mb_substr($actorName, 0, 1))) ?></span>
                                    <span class="audit-user-details">
                                        <strong><?= h($actorName) ?></strong>
                                        <span><?= h(ucfirst($actorRole)) ?></span>
                                    </span>
                                </div>
                            </td>
                            <td><span class="audit-entity-id"><?= $log['entity_id'] === null ? '-' : '#' . h($log['entity_id']) ?></span></td>
                            <td><span class="audit-event-action <?= h($actionClass) ?>"><?= h(ucwords(str_replace('_', ' ', $action))) ?></span></td>
                            <td>
                                <span class="audit-event-type"><?= h($entityType) ?></span>
                                <span class="audit-event-summary" title="<?= h($summary) ?>"><?= h($summary) ?></span>
                            </td>
                            <td><span class="audit-environment"><?= h($log['environment'] ?? 'Not configured') ?></span></td>
                            <td>
                                <time class="audit-timestamp" datetime="<?= h($createdAt->format(DateTimeInterface::ATOM)) ?>">
                                    <span><?= h($createdAt->format('j M Y')) ?></span>
                                    <span><?= h($createdAt->format('H:i')) ?></span>
                                </time>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <nav class="audit-pagination" aria-label="Audit log pages">
            <span class="audit-pagination-count">Showing <strong><?= $firstLogNumber ?>-<?= $lastLogNumber ?></strong> of <strong><?= $totalAuditLogs ?></strong> items</span>
            <div class="audit-pagination-actions">
                <?php if ($logPage > 1): ?>
                    <a class="audit-page-link" href="<?= h(appUrl('controllers/seller.php?page=audit-log&log_page=' . ($logPage - 1) . '&per_page=' . $logsPerPage)) ?>">Previous</a>
                <?php else: ?>
                    <span class="audit-page-link disabled" aria-disabled="true">Previous</span>
                <?php endif; ?>
                <span>Page <strong><?= $logPage ?></strong> of <?= $totalLogPages ?></span>
                <?php if ($logPage < $totalLogPages): ?>
                    <a class="audit-page-link next" href="<?= h(appUrl('controllers/seller.php?page=audit-log&log_page=' . ($logPage + 1) . '&per_page=' . $logsPerPage)) ?>">Next <span aria-hidden="true">→</span></a>
                <?php else: ?>
                    <span class="audit-page-link disabled" aria-disabled="true">Next</span>
                <?php endif; ?>
            </div>
            <form class="audit-page-size" method="get" action="<?= h(appUrl('controllers/seller.php')) ?>">
                <input type="hidden" name="page" value="audit-log">
                <label for="audit-per-page">Show</label>
                <select id="audit-per-page" name="per_page">
                    <?php foreach ($logsPerPageOptions as $pageSize): ?>
                        <option value="<?= $pageSize ?>" <?= $pageSize === $logsPerPage ? 'selected' : '' ?>><?= $pageSize ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Apply</button>
            </form>
        </nav>
    <?php endif; ?>
</section>
