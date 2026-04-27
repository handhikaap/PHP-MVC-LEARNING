<div class="container mt-3 ">

<div class="row">
<div class="col-6">
<h1>Daftar mahasiswa</h1>
</div>
<?php $nomor = 1;?>
<?php foreach($data['mahasiswa'] as $mhs) : ?>
    <ul style="list-style:none;">
    <li><?= $nomor ?></li>
    <li>nama : <?= $mhs['nama']?></li>
    <li>nrp : <?= $mhs['nrp']?></li>
    <li>email : <?= $mhs['email']?></li>
    <li>jurusan : <?= $mhs['jurusan']?></li>
    <?php $nomor++; ?>
    </ul>
<?php endforeach;?>


</div>
</div>