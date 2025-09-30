<?php
$page = "Our Services";   
include('navbar.html');   
include('Breadcrumb.php'); 

$data = [
    [
        "title" => "Debt Restructuring Services",
        "image" => "./assets/service19.svg",
        "desc"  => "Debt Restructuring Services designed to help businesses manage their debt more effectively, providing relief."
    ],
    [
        "title" => "Debt Restructuring Services",
        "image" => "./assets/service19.svg",
        "desc"  => "Debt Restructuring Services designed to help businesses manage their debt more effectively, providing relief."
    ],
    [
        "title" => "Debt Restructuring Services",
        "image" => "./assets/service19.svg",
        "desc"  => "Debt Restructuring Services designed to help businesses manage their debt more effectively, providing relief."
    ],
    [
        "title" => "Debt Restructuring Services",
        "image" => "./assets/service19.svg",
        "desc"  => "Debt Restructuring Services designed to help businesses manage their debt more effectively, providing relief."
    ],
    [
        "title" => "Debt Restructuring Services",
        "image" => "./assets/service19.svg",
        "desc"  => "Debt Restructuring Services designed to help businesses manage their debt more effectively, providing relief."
    ],
    [
        "title" => "Debt Restructuring Services",
        "image" => "./assets/service19.svg",
        "desc"  => "Debt Restructuring Services designed to help businesses manage their debt more effectively, providing relief."
    ],
    [
        "title" => "Debt Restructuring Services",
        "image" => "./assets/service19.svg",
        "desc"  => "Debt Restructuring Services designed to help businesses manage their debt more effectively, providing relief."
    ],
    [
        "title" => "Debt Restructuring Services",
        "image" => "./assets/service19.svg",
        "desc"  => "Debt Restructuring Services designed to help businesses manage their debt more effectively, providing relief."
    ],
    [
        "title" => "Debt Restructuring Services",
        "image" => "./assets/service19.svg",
        "desc"  => "Debt Restructuring Services designed to help businesses manage their debt more effectively, providing relief."
    ],
    [
        "title" => "Debt Restructuring Services",
        "image" => "./assets/service19.svg",
        "desc"  => "Debt Restructuring Services designed to help businesses manage their debt more effectively, providing relief."
    ],
    [
        "title" => "Debt Restructuring Services",
        "image" => "./assets/service19.svg",
        "desc"  => "Debt Restructuring Services designed to help businesses manage their debt more effectively, providing relief."
    ],
    [
        "title" => "Debt Restructuring Services",
        "image" => "./assets/service19.svg",
        "desc"  => "Debt Restructuring Services designed to help businesses manage their debt more effectively, providing relief."
    ],

    
];
?>

<div class="services grid grid-cols-3 gap-8 px-[120px] my-[40px]">
    <?php foreach($data as $service): ?>
        <div class="service-item  p-4 shadow-md rounded-lg">
            <img src="<?php echo $service['image']; ?>" alt="<?php echo $service['title']; ?>" class=" mb-4 w-20 h-20">
            <h2 class="text-xl font-semibold mb-2"><?php echo $service['title']; ?></h2>
            <p class="text-gray-600"><?php echo $service['desc']; ?></p>
            <p class="text-black-700 font-bold text-xl py-3">Read More</p>
        </div>
    <?php endforeach; ?>
</div>

<?php
include('footer.php');
?>
