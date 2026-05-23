<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<?php d($products) ?> 

<div class="row">
    <?php foreach ($products as $key => $item) : ?>         
        <div class="col-lg-4 col-md-6 mb-4"> <div class="card h-100">
                <div class="card-body text-center pt-3">
                    <img src="<?= base_url() . "img/" . $item['foto'] ?>" alt="<?= $item['nama'] ?>" class="img-fluid mb-3" style="max-height: 200px; object-fit: contain;">
                    <h5 class="card-title mb-1" style="padding: 0; font-size: 1.1rem;"><?= $item['nama'] ?></h5>
                    <p class="card-text text-danger fw-bold">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                </div>
            </div>
        </div> 
    <?php endforeach ?> 
</div>

<?= $this->endSection() ?>