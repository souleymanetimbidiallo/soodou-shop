<?php
use App\App;
use App\Table\Categorie;
use App\Table\Marque;
use App\Table\Produit;

$perPage = 12;
$filters = [
    'q' => trim((string) ($_GET['q'] ?? '')),
    'cat' => (int) ($_GET['cat'] ?? 0),
    'brands' => array_values(array_filter(array_map('intval', (array) ($_GET['brands'] ?? [])))),
    'min' => is_numeric($_GET['min'] ?? null) ? (string) (float) $_GET['min'] : '',
    'max' => is_numeric($_GET['max'] ?? null) ? (string) (float) $_GET['max'] : '',
    'promo' => !empty($_GET['promo']),
    'stock' => !empty($_GET['stock']),
    'sort' => array_key_exists($_GET['sort'] ?? '', Produit::SORTS) ? $_GET['sort'] : 'nouveautes',
];
$currentPage = max(1, (int) ($_GET['page'] ?? 1));
$result = Produit::search($filters, $currentPage, $perPage);
$pages = (int) ceil($result['total'] / $perPage);

$categories = Categorie::withCounts();
$brands = Marque::withCounts();
$range = Produit::priceRange();
$currentCategory = null;
foreach($categories as $c){
    if((int) $c->id === $filters['cat']){
        $currentCategory = $c;
    }
}
if($filters['cat'] && !$currentCategory){
    App::notFound();
}

$title = $currentCategory ? $currentCategory->titre : ($filters['q'] !== '' ? 'Résultats pour « '.$filters['q'].' »' : ($filters['promo'] ? 'Promotions' : 'Tout le catalogue'));
App::setTitle($title);

/** URL du catalogue avec les filtres actuels modifiés. */
$link = function(array $changes = []) use ($filters){
    $params = array_merge($filters, $changes);
    $params['promo'] = $params['promo'] ? 1 : null;
    $params['stock'] = $params['stock'] ? 1 : null;
    if(($params['sort'] ?? '') === 'nouveautes'){
        unset($params['sort']);
    }
    $params = array_filter($params, fn($v) => $v !== null && $v !== '' && $v !== 0 && $v !== []);
    return url('catalogue', $params);
};

$brandNames = [];
foreach($brands as $b){
    $brandNames[$b->id] = $b->nom;
}
$chips = [];
if($filters['q'] !== '') $chips[] = ['« '.$filters['q'].' »', $link(['q' => ''])];
foreach($filters['brands'] as $id){
    if(isset($brandNames[$id])) $chips[] = [$brandNames[$id], $link(['brands' => array_values(array_diff($filters['brands'], [$id]))])];
}
if($filters['min'] !== '') $chips[] = ['Dès '.money($filters['min']), $link(['min' => ''])];
if($filters['max'] !== '') $chips[] = ['Jusqu\'à '.money($filters['max']), $link(['max' => ''])];
if($filters['promo']) $chips[] = ['En promotion', $link(['promo' => false])];
if($filters['stock']) $chips[] = ['En stock', $link(['stock' => false])];
?>
<div class="container">
    <div class="page-head">
        <nav aria-label="Fil d'Ariane">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                <?php if($currentCategory): ?>
                    <li class="breadcrumb-item"><a href="<?= url('catalogue') ?>">Catalogue</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= e($currentCategory->titre) ?></li>
                <?php else: ?>
                    <li class="breadcrumb-item active" aria-current="page">Catalogue</li>
                <?php endif; ?>
            </ol>
        </nav>
        <h1><?= e($title) ?></h1>
        <?php if($currentCategory): ?><p><?= e($currentCategory->description) ?></p><?php endif; ?>
    </div>

    <div class="row g-4">
        <aside class="col-lg-3">
            <button class="btn btn-outline-dark w-100 d-lg-none mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#filters" aria-expanded="false" aria-controls="filters">
                <i class="bi bi-sliders me-1"></i> Filtres
            </button>
            <form id="filters" class="filters collapse d-lg-block" action="index.php" method="get" data-autosubmit>
                <input type="hidden" name="p" value="catalogue">
                <?php if($filters['q'] !== ''): ?><input type="hidden" name="q" value="<?= e($filters['q']) ?>"><?php endif; ?>
                <?php if($filters['cat']): ?><input type="hidden" name="cat" value="<?= $filters['cat'] ?>"><?php endif; ?>
                <input type="hidden" name="sort" value="<?= e($filters['sort']) ?>">

                <div class="filter-group">
                    <div class="filter-title">Catégories</div>
                    <div class="filter-list">
                        <a href="<?= $link(['cat' => 0]) ?>" class="<?= !$filters['cat'] ? 'active' : '' ?>">Toutes les catégories</a>
                        <?php foreach($categories as $cat): ?>
                            <a href="<?= $link(['cat' => (int) $cat->id]) ?>" class="<?= $filters['cat'] === (int) $cat->id ? 'active' : '' ?>">
                                <span><?= e($cat->titre) ?></span><span class="count"><?= (int) $cat->nb_produits ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="filter-group">
                    <div class="filter-title">Marques</div>
                    <?php foreach($brands as $brand): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="brands[]" value="<?= (int) $brand->id ?>" id="brand-<?= (int) $brand->id ?>" <?= in_array((int) $brand->id, $filters['brands'], true) ? 'checked' : '' ?>>
                            <label class="form-check-label d-flex justify-content-between" for="brand-<?= (int) $brand->id ?>">
                                <?= e($brand->nom) ?> <span class="text-muted small ms-2"><?= (int) $brand->nb_produits ?></span>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="filter-group">
                    <div class="filter-title">Prix</div>
                    <div class="d-flex gap-2 align-items-center">
                        <input type="number" class="form-control form-control-sm" name="min" min="0" step="1" value="<?= e($filters['min']) ?>" placeholder="<?= (int) $range['min'] ?> €" aria-label="Prix minimum">
                        <span class="text-muted">–</span>
                        <input type="number" class="form-control form-control-sm" name="max" min="0" step="1" value="<?= e($filters['max']) ?>" placeholder="<?= (int) $range['max'] ?> €" aria-label="Prix maximum">
                    </div>
                </div>

                <div class="filter-group">
                    <div class="filter-title">Disponibilité</div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="promo" value="1" id="f-promo" <?= $filters['promo'] ? 'checked' : '' ?>>
                        <label class="form-check-label" for="f-promo">En promotion</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="stock" value="1" id="f-stock" <?= $filters['stock'] ? 'checked' : '' ?>>
                        <label class="form-check-label" for="f-stock">En stock uniquement</label>
                    </div>
                </div>

                <noscript><button class="btn btn-dark w-100 mt-3">Appliquer</button></noscript>
            </form>
        </aside>

        <div class="col-lg-9">
            <div class="catalogue-toolbar">
                <span class="result-count"><strong><?= $result['total'] ?></strong> produit<?= $result['total'] > 1 ? 's' : '' ?></span>
                <form action="index.php" method="get" class="d-flex align-items-center gap-2" data-autosubmit>
                    <?php foreach(array_diff_key($filters, ['sort' => 1, 'brands' => 1]) as $k => $v): ?>
                        <?php if($v !== '' && $v !== 0 && $v !== false): ?><input type="hidden" name="<?= e($k) ?>" value="<?= e($v === true ? 1 : $v) ?>"><?php endif; ?>
                    <?php endforeach; ?>
                    <?php foreach($filters['brands'] as $b): ?><input type="hidden" name="brands[]" value="<?= $b ?>"><?php endforeach; ?>
                    <input type="hidden" name="p" value="catalogue">
                    <label for="sort" class="text-muted small text-nowrap">Trier par</label>
                    <select id="sort" name="sort" class="form-select form-select-sm">
                        <?php foreach(['nouveautes' => 'Nouveautés', 'ventes' => 'Meilleures ventes', 'prix_asc' => 'Prix croissant', 'prix_desc' => 'Prix décroissant', 'nom' => 'Nom (A-Z)'] as $value => $label): ?>
                            <option value="<?= $value ?>" <?= $filters['sort'] === $value ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>

            <?php if($chips): ?>
                <div class="active-filters">
                    <?php foreach($chips as [$label, $href]): ?>
                        <a class="chip" href="<?= $href ?>"><?= e($label) ?> <i class="bi bi-x"></i></a>
                    <?php endforeach; ?>
                    <a class="chip" href="<?= url('catalogue', $filters['cat'] ? ['cat' => $filters['cat']] : []) ?>">Tout effacer</a>
                </div>
            <?php endif; ?>

            <?php if($result['items']): ?>
                <div class="product-grid cols-3">
                    <?php foreach($result['items'] as $product) partial('product-card', ['product' => $product]); ?>
                </div>

                <?php if($pages > 1): ?>
                    <nav class="mt-5" aria-label="Pagination">
                        <ul class="pagination justify-content-center">
                            <?php for($i = 1; $i <= $pages; $i++): ?>
                                <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= $link(['page' => $i]) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-search"></i>
                    <h2 class="h5 mt-3">Aucun produit ne correspond à votre recherche</h2>
                    <p class="text-muted">Essayez d'autres mots-clés ou retirez quelques filtres.</p>
                    <a href="<?= url('catalogue') ?>" class="btn btn-dark">Voir tout le catalogue</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
