<section class="seller-dashboard-hero" aria-labelledby="seller-dashboard-heading">
    <div class="seller-dashboard-welcome">
        <img class="hsn-logo seller-dashboard-logo" src="<?= h(appUrl('assets/images/hsn-logo.jpg')) ?>" alt="HSN Service Perfection logo">
        <span class="seller-dashboard-kicker">SELLER PORTAL <span aria-hidden="true">/</span> STORE OVERVIEW</span>
        <h1 id="seller-dashboard-heading">Welcome back, <?= h($user['display_name']) ?></h1>
        <p>Manage your buyers, purchases, and store activity in one place.</p>
        <div class="seller-dashboard-badges">
            <span class="seller-dashboard-badge"><i aria-hidden="true"></i> Seller workspace</span>
            <span class="seller-dashboard-badge">HSN Philippines</span>
        </div>
    </div>
    <aside class="seller-store-card" aria-label="Store overview summary">
        <div class="seller-store-card-top">
            <span>HSN PHILIPPINES</span>
            <span class="seller-store-card-label"><i aria-hidden="true"></i> STORE OVERVIEW</span>
        </div>
        <div class="seller-store-card-main">
            <span>REGISTERED BUYERS</span>
            <strong><?= count($buyers) ?></strong>
        </div>
        <div class="seller-store-card-footer">
            <div><span>Registered purchases</span><strong><?= $totalCards ?></strong></div>
            <div><span>Buyers with purchases</span><strong><?= $buyersWithCards ?></strong></div>
        </div>
    </aside>
</section>

<section class="seller-metrics" aria-label="Store totals">
    <article class="metric-card">
        <span class="metric-icon" aria-hidden="true">B</span>
        <div><div class="metric-label">Total buyers</div><div class="metric-number"><?= count($buyers) ?></div></div>
    </article>
    <article class="metric-card">
        <span class="metric-icon purchases" aria-hidden="true">P</span>
        <div><div class="metric-label">Registered purchases</div><div class="metric-number"><?= $totalCards ?></div></div>
    </article>
    <article class="metric-card">
        <span class="metric-icon active" aria-hidden="true">A</span>
        <div><div class="metric-label">Buyers with purchases</div><div class="metric-number"><?= $buyersWithCards ?></div></div>
    </article>
</section>

<section class="seller-charts" aria-label="Purchase analytics">
    <article class="panel analytics-panel trend-panel">
        <div class="panel-heading">
            <div><h2>Purchase trend</h2><p class="muted">Purchases by date over the last six months</p></div>
            <span class="chart-period">6 MONTHS</span>
        </div>
        <?php if ($totalCards === 0): ?>
            <div class="empty">Purchase activity will appear here when purchases are registered.</div>
        <?php else: ?>
            <?php
            $chartMonths = array_values($monthlyPurchases);
            $chartStartX = 44.0;
            $chartEndX = 556.0;
            $chartBaseline = 166.0;
            $chartAmplitude = 112.0;
            $chartStep = ($chartEndX - $chartStartX) / max(1, count($chartMonths) - 1);
            $wavePoints = [];
            foreach ($chartMonths as $index => $month) {
                $wavePoints[] = [
                    'x' => $chartStartX + $chartStep * $index,
                    'y' => $chartBaseline - ((int) $month['count'] / $maxMonthlyPurchases * $chartAmplitude),
                    'label' => $month['label'],
                    'count' => (int) $month['count'],
                ];
            }
            $svgNumber = static function (float $number): string {
                return number_format($number, 2, '.', '');
            };
            $waveLinePath = 'M ' . $svgNumber($wavePoints[0]['x']) . ' ' . $svgNumber($wavePoints[0]['y']);
            for ($index = 0; $index < count($wavePoints) - 1; $index++) {
                $previous = $wavePoints[max(0, $index - 1)];
                $start = $wavePoints[$index];
                $end = $wavePoints[$index + 1];
                $next = $wavePoints[min(count($wavePoints) - 1, $index + 2)];
                $controlOneX = $start['x'] + ($end['x'] - $previous['x']) / 6;
                $controlOneY = $start['y'] + ($end['y'] - $previous['y']) / 6;
                $controlTwoX = $end['x'] - ($next['x'] - $start['x']) / 6;
                $controlTwoY = $end['y'] - ($next['y'] - $start['y']) / 6;
                $waveLinePath .= ' C ' . $svgNumber($controlOneX) . ' ' . $svgNumber($controlOneY)
                    . ', ' . $svgNumber($controlTwoX) . ' ' . $svgNumber($controlTwoY)
                    . ', ' . $svgNumber($end['x']) . ' ' . $svgNumber($end['y']);
            }
            $waveAreaPath = $waveLinePath
                . ' L ' . $svgNumber($wavePoints[count($wavePoints) - 1]['x']) . ' ' . $svgNumber($chartBaseline)
                . ' L ' . $svgNumber($wavePoints[0]['x']) . ' ' . $svgNumber($chartBaseline)
                . ' Z';
            $chartDescription = implode(', ', array_map(static function (array $month): string {
                return $month['label'] . ': ' . $month['count'];
            }, $chartMonths));
            ?>
            <svg class="trend-wave-chart" viewBox="0 0 600 220" preserveAspectRatio="none" role="img" aria-label="<?= h('Monthly purchases over the last six months: ' . $chartDescription) ?>">
                <title>Purchases by month over the last six months</title>
                <defs>
                    <linearGradient id="purchase-wave-fill" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#df9a4e" stop-opacity=".28"></stop>
                        <stop offset="100%" stop-color="#df9a4e" stop-opacity=".015"></stop>
                    </linearGradient>
                    <linearGradient id="purchase-wave-line" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#d49242"></stop>
                        <stop offset="100%" stop-color="#a95e2c"></stop>
                    </linearGradient>
                </defs>
                <g class="wave-grid" aria-hidden="true">
                    <line x1="30" y1="54" x2="570" y2="54"></line>
                    <line x1="30" y1="92" x2="570" y2="92"></line>
                    <line x1="30" y1="130" x2="570" y2="130"></line>
                    <line x1="30" y1="<?= $chartBaseline ?>" x2="570" y2="<?= $chartBaseline ?>"></line>
                </g>
                <path class="wave-area" d="<?= h($waveAreaPath) ?>"></path>
                <path class="wave-line" d="<?= h($waveLinePath) ?>"></path>
                <?php foreach ($wavePoints as $point): ?>
                    <circle class="wave-point" cx="<?= $svgNumber($point['x']) ?>" cy="<?= $svgNumber($point['y']) ?>" r="5"></circle>
                    <text class="wave-value" x="<?= $svgNumber($point['x']) ?>" y="<?= $svgNumber(max(18, $point['y'] - 15)) ?>" text-anchor="middle"><?= $point['count'] ?></text>
                    <text class="wave-label" x="<?= $svgNumber($point['x']) ?>" y="202" text-anchor="middle"><?= h($point['label']) ?></text>
                <?php endforeach; ?>
            </svg>
        <?php endif; ?>
    </article>

    <article class="panel analytics-panel tier-panel">
        <div class="panel-heading">
            <div><h2>Buyer levels</h2><p class="muted">Customer mix by VIP level</p></div>
        </div>
        <?php if ($totalLevelBuyers === 0): ?>
            <div class="empty">Buyer levels will appear here when buyers register.</div>
        <?php else: ?>
            <div class="tier-chart">
                <div class="donut-chart" role="img" aria-label="Buyer levels: <?= count(array_filter($customerLevels, function (array $level): bool { return $level['buyers'] > 0; })) ?> customer categories" style="background:<?= h($donutStyle) ?>">
                    <div class="donut-center"><strong><?= $totalLevelBuyers ?></strong><span>buyers</span></div>
                </div>
                <ul class="tier-legend">
                    <?php foreach ($customerLevels as $level): ?>
                        <?php $share = $totalLevelBuyers > 0 ? (int) round($level['buyers'] / $totalLevelBuyers * 100) : 0; ?>
                        <li>
                            <span class="tier-dot" style="--tier-color:<?= h($level['color']) ?>"></span>
                            <span class="tier-name"><?= h($level['label']) ?></span>
                            <strong><?= $level['buyers'] ?></strong>
                            <span class="tier-share"><?= $share ?>%</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </article>

    <article class="panel analytics-panel top-buyers-panel">
        <div class="panel-heading">
            <div><h2>Buyer leaderboard</h2><p class="muted">Your most active customers, ranked by purchases</p></div>
            <span class="chart-period">TOP 5</span>
        </div>
        <?php if ($chartBuyers === []): ?>
            <div class="empty">Buyer activity will appear here after buyers register.</div>
        <?php else: ?>
            <ol class="buyer-leaderboard">
                <?php $loopIndex = 0; ?>
                <?php foreach ($chartBuyers as $buyer): ?>
                    <?php
                    $rank = $loopIndex + 1;
                    $width = max(4, (int) round(((int) $buyer['card_count'] / $maxCards) * 100));
                    $levelClass = 'level-' . $buyer['customer_type'];
                    ?>
                    <li>
                        <a class="leaderboard-row<?= $rank === 1 ? ' leading-buyer' : '' ?>" href="<?= h(appUrl('controllers/buyers/view.php?id=' . (int) $buyer['id'])) ?>">
                            <span class="leader-rank"><?= str_pad((string) $rank, 2, '0', STR_PAD_LEFT) ?></span>
                            <span class="leader-avatar" aria-hidden="true"><?= h(mb_strtoupper(mb_substr($buyer['name'], 0, 1))) ?></span>
                            <div class="leader-details">
                                <div class="leader-title">
                                    <div class="leader-identity">
                                        <strong title="<?= h($buyer['name']) ?>"><?= h($buyer['name']) ?></strong>
                                        <span><?= h($buyer['buyer_code']) ?></span>
                                    </div>
                                    <span class="leader-level <?= h($levelClass) ?>"><?= h(CUSTOMER_TYPES[$buyer['customer_type']] ?? 'Regular customer') ?></span>
                                </div>
                                <div class="leader-progress" aria-hidden="true"><span style="width:<?= $width ?>%"></span></div>
                            </div>
                            <div class="leader-purchases">
                                <strong><?= (int) $buyer['card_count'] ?></strong>
                                <span><?= (int) $buyer['card_count'] === 1 ? 'purchase' : 'purchases' ?></span>
                            </div>
                        </a>
                    </li>
                    <?php $loopIndex++; ?>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>
    </article>

    <article class="panel analytics-panel device-types-panel">
        <div class="panel-heading">
            <div><h2>Top 5 device types</h2><p class="muted">Highest purchase volume by device category</p></div>
            <span class="chart-period">TOP 5</span>
        </div>
        <?php if ($totalDeviceTypePurchases === 0): ?>
            <div class="empty">Device type purchases will appear here when purchases are registered.</div>
        <?php else: ?>
            <ul class="device-type-grid" aria-label="Purchases by device type">
                <?php foreach ($deviceTypePurchases as $deviceIndex => $deviceType): ?>
                    <li class="device-type-item">
                        <a class="device-type-link" href="<?= h(appUrl('controllers/seller.php?page=buyers&device_type=' . urlencode($deviceType['type']))) ?>" aria-label="<?= h('Show buyers who purchased ' . $deviceType['type']) ?>">
                            <div class="device-type-card-heading">
                                <span class="device-type-icon" aria-hidden="true"><?= h($deviceType['icon']) ?></span>
                                <div class="device-type-badges">
                                    <span class="device-type-rank">#<?= str_pad((string) ($deviceIndex + 1), 2, '0', STR_PAD_LEFT) ?></span>
                                    <span class="device-type-share"><?= $deviceType['share'] ?>% share</span>
                                </div>
                            </div>
                            <div class="device-type-info">
                                <strong class="device-type-label"><?= h($deviceType['type']) ?></strong>
                                <div class="device-type-total">
                                    <strong><?= $deviceType['count'] ?></strong>
                                    <span><?= $deviceType['count'] === 1 ? 'purchase' : 'purchases' ?></span>
                                </div>
                            </div>
                            <div class="device-type-meter" role="img" aria-label="<?= h($deviceType['type']) ?>: <?= $deviceType['count'] ?> <?= $deviceType['count'] === 1 ? 'purchase' : 'purchases' ?>, <?= $deviceType['share'] ?> percent of all purchases">
                                <span style="width:<?= $deviceType['share'] ?>%"></span>
                            </div>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>
</section>
