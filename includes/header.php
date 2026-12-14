<header id="header" class="header">
  <div class="logo">
    <!-- <img src="images/logo.png" alt="salah_bakhash logo"> -->
    <span>S</span>alah
  </div>
  <button type="button" id="navToggler" class="nav-toggler d-none" aria-label="<?= __('Menu') ?>" aria-controls="navigation" aria-expanded="false">
    <span></span>
  </button>
  <nav id="navigation" class="navbar" aria-label="<?= __('Main navigation') ?>">
    <ul class="links">
      <?php foreach (['home' => 'home', 'about' => 'user', 'portfolio' => 'briefcase', 'contact' => 'comments'] as $section => $icon) : ?>
        <li>
          <a href="/<?= $_lang ?>/<?= $section ?>" data-page="<?= $section ?>" class="targeted-link<?= $_page === $section ? ' active' : '' ?>"<?= $_page === $section ? ($isProjectRoute ? ' aria-current="location"' : ' aria-current="page"') : '' ?>>
            <i class="fa fa-<?= $icon ?>" aria-hidden="true"></i> <?= __($section) ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </nav>
</header>
