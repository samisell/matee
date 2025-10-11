<?php
$page_title = 'Our Properties';
$active_page = 'properties';
include 'partials/_header.php';

use Illuminate\Database\Capsule\Manager as Capsule;

$properties = Capsule::table('properties')->get();

?>

<section class="page-header-section" style="background-image: url('https://images.unsplash.com/photo-1582407947304-fd86f028f716?w=1600');">
    <div class="container">
        <h1 class="luxury-title">Our Properties</h1>
        <p class="subtitle">Explore our collection of luxurious properties.</p>
    </div>
</section>

<section class="properties-section" style="padding: 80px 0;">
    <div class="container">
        <div class="row">
            <?php foreach ($properties as $property): ?>
                <div class="col-md-4">
                    <div class="card mb-4">
                        <img src="<?= htmlspecialchars(json_decode($property->images)[0]) ?>" class="card-img-top" alt="<?= htmlspecialchars($property->title) ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($property->title) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($property->description) ?></p>
                            <a href="/booking?property_id=<?= $property->id ?>" class="btn btn-primary">Book Now</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
include 'partials/_footer.php';
?>