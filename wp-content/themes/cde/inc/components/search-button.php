<form action="<?= home_url(); ?>" method="get" class="search <?= is_search() ? 'search--result' : ''?>">
  <div class="search__wrapper">
    <input type="text" name="s" placeholder="Faça sua busca aqui">
    <button type="submit" class="btn-icon">
      <i class="icon-search"></i>
    </button>
  </div>
  <button type="submit" class="btn btn--primary search__submit">
    Buscar
  </button>
</form>