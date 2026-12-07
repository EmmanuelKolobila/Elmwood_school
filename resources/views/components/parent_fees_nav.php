<?php
use App\Helpers\View;

$cId = (int)($activeChild['id'] ?? 0);
$uri = $_SERVER['REQUEST_URI'] ?? '';
$items = [
    ['url' => '/parent/fees',                'match' => 'overview',       'icon' => 'fa-chart-pie',           'label' => 'Overview'],
    ['url' => '/parent/fees/breakdown',      'match' => '/breakdown',     'icon' => 'fa-list-check',          'label' => "My Children's Fees"],
    ['url' => '/parent/fees/pay',            'match' => '/pay',           'icon' => 'fa-credit-card',         'label' => 'Pay Online'],
    ['url' => '/parent/fees/report-payment', 'match' => '/report-payment','icon' => 'fa-cloud-arrow-up',    'label' => 'Report Payment'],
    ['url' => '/parent/fees/schedule',       'match' => '/schedule',      'icon' => 'fa-calendar-days',       'label' => 'Instalments'],
    ['url' => '/parent/fees/history',        'match' => '/history',       'icon' => 'fa-clock-rotate-left',   'label' => 'Payment History'],
    ['url' => '/parent/fees/notices',        'match' => '/notices',       'icon' => 'fa-bell',                'label' => 'Fee Notices'],
];
?>
<style>
.parent-fees-scroll-nav {
    display: flex;
    flex-wrap: nowrap;
    justify-content: flex-start;
    justify-content: safe center;
    overflow-x: auto;
    gap: 0.5rem;
    padding-bottom: 0.65rem;
    margin-bottom: 1.25rem;
    border-bottom: 1px solid var(--eis-border);
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
}
.parent-fees-scroll-nav::-webkit-scrollbar {
    display: none;
}
.parent-fees-scroll-nav .fees-nav-pill {
    flex-shrink: 0;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 0.48rem 0.95rem;
    line-height: 1.25;
    background-color: #ffffff;
    border: 1.5px solid var(--eis-border);
    color: var(--eis-text);
    font-weight: 500;
    transition: all 0.2s ease;
}
.parent-fees-scroll-nav .fees-nav-pill:hover,
.parent-fees-scroll-nav .fees-nav-pill:focus {
    background-color: var(--eis-primary) !important;
    border-color: var(--eis-primary) !important;
    color: #ffffff !important;
}
.parent-fees-scroll-nav .fees-nav-pill:hover i,
.parent-fees-scroll-nav .fees-nav-pill:focus i {
    color: #ffffff !important;
}
.parent-fees-scroll-nav .fees-nav-pill.active {
    background-color: var(--eis-primary) !important;
    border-color: var(--eis-primary) !important;
    color: #ffffff !important;
    font-weight: 600;
    box-shadow: 0 3px 10px rgba(93, 121, 54, 0.25);
}
.parent-fees-scroll-nav .fees-nav-pill.active:hover {
    background-color: var(--eis-primary-hover) !important;
    border-color: var(--eis-primary-hover) !important;
    color: #ffffff !important;
}
@media (min-width: 768px) {
    .parent-fees-scroll-nav {
        flex-wrap: wrap;
        justify-content: center;
        overflow-x: visible;
    }
}
</style>
<div class="parent-fees-scroll-nav" id="parentFeesScrollNav">
    <?php foreach ($items as $it): ?>
        <?php
            $isOverview = $it['match'] === 'overview' && (preg_match('#/parent/fees/?(\?.*)?$#', $uri) === 1);
            $active = $isOverview || ($it['match'] !== 'overview' && str_contains($uri, $it['match']));
        ?>
        <a href="<?= View::url($it['url'] . ($cId > 0 ? '?child_id=' . $cId : '')) ?>"
           class="btn btn-sm rounded-pill px-3 fees-nav-pill <?= $active ? 'active' : '' ?>">
            <i class="fa-solid <?= $it['icon'] ?> me-1"></i><span><?= View::e($it['label']) ?></span>
        </a>
    <?php endforeach; ?>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var nav = document.getElementById('parentFeesScrollNav');
    var active = nav ? nav.querySelector('.fees-nav-pill.active') : null;
    if (nav && active && nav.scrollWidth > nav.clientWidth) {
        active.scrollIntoView({ behavior: 'auto', inline: 'center', block: 'nearest' });
    }
});
</script>
