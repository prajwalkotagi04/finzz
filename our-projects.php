<?php
    $page = 'Our Projects';
    include('navbar.html');
    include('Breadcrumb.php');

    $projects = [
        [
            "title" => "Future Forward Pioneering New Frontiers",
            "image" => "./assets/project-img17.png"
        ],
        [
            "title" => "Future Forward Pioneering New Frontiers",
            "image" => "./assets/project-img18.png"
        ],
        [
            "title" => "Future Forward Pioneering New Frontiers",
            "image" => "./assets/project-img19.png"
        ],
        [
            "title" => "Future Forward Pioneering New Frontiers",
            "image" => "./assets/project-img17.png"
        ],
        [
            "title" => "Future Forward Pioneering New Frontiers",
            "image" => "./assets/project-img18.png"
        ],
        [
            "title" => "Future Forward Pioneering New Frontiers",
            "image" => "./assets/project-img19.png"
        ],
        [
            "title" => "Future Forward Pioneering New Frontiers",
            "image" => "./assets/project-img17.png"
        ],
        [
            "title" => "Future Forward Pioneering New Frontiers",
            "image" => "./assets/project-img18.png"
        ],
        [
            "title" => "Future Forward Pioneering New Frontiers",
            "image" => "./assets/project-img19.png"
        ]
    ];
?>

<div class="px-[70px] py-[50px]">
<div class="grid grid-cols-3 gap-6 p-6">
    <?php foreach($projects as $project): ?>
        <div class="rounded-xl shadow-lg overflow-hidden bg-white">
            <img src="<?php echo $project['image']; ?>" alt="" class="w-full h-60 object-cover">
            <div class="py-6 px-4">
                <h4 class="text-lg font-semibold"><?php echo $project['title']; ?></h4>
            </div>
        </div>
    <?php endforeach; ?>
</div>
</div>
<?php
    include('footer.php');
?>
