<?php

/** @var yii\web\View $this */

$this->title = 'My Yii Application';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4 text-main"></h1>

        <p class="lead">Природа, религия и культура - вот, что общего у Бурят и Монголов! Мы делаем расстояние между ними ещё меньше</p>

    </div>

    <div class="body-content">

        <div class="row">
            <div class="col-lg-4 mb-3 cyrcle text-center">
                <h2>Культура</h2>

                <img src="/web/img/1.jpg" alt="культура">
            </div>
            <div class="col-lg-4 mb-3 cyrcle text-center">
                <h2>Религия</h2>

                <img src="/web/img/2.jpg" alt="Религия">
                
            </div>
            <div class="col-lg-4 cyrcle text-center">
                <h2>Природа</h2>

                <img src="/web/img/3.jpg" alt="Природа">
                
            </div>
        </div>

    </div>
</div>

<div class="d-flex justify-content-center">
    <div id="carouselExampleInterval" class="carousel slide class-slider" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active" data-bs-interval="10000">
          <img src="/web/img/12.jpg" class="d-block w-100" alt="фото на слайдере">
        </div>
        <div class="carousel-item" data-bs-interval="2000">
          <img src="/web/img/13.jpg" class="d-block w-100" alt="фото на слайдере2">
        </div>
        <div class="carousel-item">
          <img src="/web/img/14.jpg" class="d-block w-100" alt="фото на слайдере3">
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
</div>
<?php
$this->registerJsFile(
    'js/string.js',
    ['depends' => [yii\web\JqueryAsset::class]]
);