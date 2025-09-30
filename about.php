<?php
    $page = "About Us";
    include('navbar.html');
    include('Breadcrumb.php');
?>

  <div class="grid grid-cols-1 md:grid-cols-2 px-[50px] md:mx-[60px] gap-8 py-12">
    <!-- Left Column -->
    <div class="flex flex-col justify-center gap-6">
      <h3 class="p-2 bg-green-50 text-green-600 w-max text-center rounded">About Us</h3>
      <h2 class="text-4xl md:text-5xl font-bold">Know Your Trusted Partner in Business and Finance</h2>
      <p class="text-gray-700">
        We believe that every business deserves a strong financial foundation. With decades of experience in the
        industry, our team is dedicated to providing personalized, strategic financial solutions that help our clients
        thrive.
      </p>

      <!-- Cards -->
      <div class="flex items-start shadow bg-blue-50 p-4 rounded-lg gap-4">
        <div class="p-2 bg-green-500 rounded-lg">
        <img src="./assets/about-icon.svg" alt="about" class="w-12 h-12">
        </div>
        <div>
          <h3 class="font-semibold text-xl">Financial Solution</h3>
          <p class="text-gray-600 text-md">From startups to established corporations, we offer tailored advice and services designed to navigate.</p>
        </div>
      </div>

      <div class="flex items-start shadow bg-blue-50 p-4 rounded-lg gap-4">
        <div class="p-2 bg-green-500 rounded-lg">
        <img src="./assets/about-icon.svg" alt="about" class="w-12 h-12 ">

        </div>
        <div>
          <h3 class="font-semibold text-xl">Financial Solution</h3>
          <p class="text-gray-600 text-md">From startups to established corporations, we offer tailored advice and services designed to navigate.</p>
        </div>
      </div>

      <button class="bg-green-50 text-green-600 px-6 py-2 rounded mt-4 hover:bg-green-500 transition w-[150px]">Learn More</button>
    </div>

    <!-- Right Column -->
    <div class="flex flex-col gap-4">
      <div class="flex gap-4 h-[420px]">
        <img src="./assets/about-img9.png" alt="" class="w-full rounded-lg">
        <img src="./assets/about-img10.png" alt="" class="rounded-lg">
      </div>
      <div>
        <img src="./assets/about-img11.png" alt="" class="w-full rounded-lg">
      </div>
    </div>
  </div>


  <!-- 2 section -->

  <div class="grid grid-cols-1 md:grid-cols-2 gap-8 px-6 md:px-[120px] bg-blue-50 py-[60px]">
    <!-- Images Section -->
    <div class="relative">
      <!-- Decorative element -->
      <img src="./assets/elements40.png" alt="Decorative Elements" class="absolute top-10 left-12 w-[120px] h-[130px]">

      <!-- Main image -->
       
      <img src="./assets/about-img4.png" alt="Team working together"
        class="absolute top-[120px] left-20 w-[320px] h-[500px] z-20 shadow m-2 p-2 bg-white rounded-[180px]">

      <!-- Secondary image overlapping -->
      <img src="./assets/about-img5.png" alt="Financial planning illustration"
        class="absolute top-0 left-[300px] w-[320px] h-[500px]  z-10">
    </div>


    <!-- Content Section -->
    <div class="flex flex-col justify-center gap-6 py-[100px]">
      <h4 class="text-sm bg-green-50 text-green-500 p-3 px-5 w-[180px] text-center font-bold">Why Choose Us</h4>
      <h2 class="text-4xl font-bold">Building Financial Success, One Business at a Time</h2>
      <p class="text-gray-600">
        We believe that every business deserves a strong financial foundation. With decades of experience in the
        industry, our team is dedicated to providing personalized, strategic financial solutions that help our clients
        thrive.
      </p>

      <div class="grid grid-cols-3 sm:flex-row space-y-4 sm:space-y-0 sm:space-x-12 mt-4">
        <div class="text-center space-y-4">
          <h2 class="text-2xl font-bold">1,023+</h2>
          <p class="text-gray-500">Global Customers</p>
        </div>
        <div class="text-center space-y-4">
          <h2 class="text-2xl font-bold">30+</h2>
          <p class="text-gray-500">Years of Experience</p>
        </div>
        <div class="text-center space-y-4">
          <h2 class="text-2xl font-bold">4,500+</h2>
          <p class="text-gray-500">Completed Projects</p>
        </div>
      </div>

      <button
        class="bg-green-50 text-green-500 text-md p-3 px-5 rounded-lg w-max mt-4 hover:bg-green-100 transition font-semibold">
        Learn More
      </button>
    </div>
  </div>


  <!-- Our mission & vision -->
   <div class="justify-center py-10">
    <!-- Section heading -->
    <h2 class="mx-auto w-[220px] rounded-lg text-center bg-green-50 text-green-500 font-bold py-1">
      Our mission & vision
    </h2>
    <h1 class="text-4xl font-bold text-center mt-4">
      Your Trusted Partner in<br> Business & Finance
    </h1>

    <!-- Grid section -->
    <div class="grid grid-cols-3 gap-10 px-[120px] py-[40px]">

      <!-- Card 1 -->
      <div class="bg-blue-50 w-[420px] h-[270px] rounded-lg flex flex-col justify-center items-center" id="target1">
        <img src="./assets/mission-icon1.svg" alt="Decorative Elements" class="w-[60px] h-[60px] opacity-80 mb-4">
        <h2 class="text-xl font-semibold">Our Vision</h2>
      </div>

      <!-- Card 2 -->
      <div class="bg-blue-50 w-[420px] h-[270px] rounded-lg flex flex-col justify-center items-center" id="target2">
        <img src="./assets/mission-icon1.svg" alt="Decorative Elements" class="w-[60px] h-[60px] opacity-80 mb-4">
        <h2 class="text-xl font-semibold">Our Mission</h2>
      </div>

      <!-- Card 3 -->
      <div class="bg-blue-50 w-[420px] h-[270px] rounded-lg flex flex-col justify-center items-center" id="target3">
        <img src="./assets/mission-icon1.svg" alt="Decorative Elements" class="w-[60px] h-[60px] opacity-80 mb-4">
        <h2 class="text-xl font-semibold">Our Finazze</h2>
      </div>
    </div>

    <!-- Tab 1 -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 px-6 md:px-[120px] py-12 items-center default">
      <div class="space-y-4">
        <h2 class="text-5xl font-bold">Our Vision</h2>
        <p class="text-base leading-relaxed">
          Our mission is to empower businesses with innovative financial strategies that drive sustainable growth &
          long-term success. We are committed to providing tailored solutions that address the unique challenges of each
          client, ensuring.
        </p>
        <p class="text-base leading-relaxed">
          Our vision is to become a global leader in financial consulting, recognized for transforming businesses
          through strategic, data-driven solutions. We aim to foster a future businesses of all sizes can access the
          financial expertise.
        </p>
        <ul class="list-disc pl-5 space-y-2 text-xl">
          <li>Client-Focused Solutions and Results</li>
          <li>Flexible, Value Driven Approach</li>
          <li>Warning of updated legal risks for customers</li>
          <li>A team of experienced and highly specialized</li>
        </ul>
        <button class="mt-6 px-10 py-3 bg-green-50 text-green-800 rounded-lg shadow-md  transition">
          Learn More
        </button>
      </div>
      <div>
        <img src="./assets/mission-img1.png" alt="Mission illustration" class="w-full rounded-xl shadow-lg">
      </div>
    </div>

    <!-- tab 2 -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 px-6 md:px-[120px] py-12 items-center hidden default1">
      <div class="space-y-4">
        <h2 class="text-5xl font-bold">Our Mission</h2>
        <p class="text-base leading-relaxed">
          Our mission is to empower businesses with innovative financial strategies that drive sustainable growth &
          long-term success. We are committed to providing tailored solutions that address the unique challenges of each
          client, ensuring.
        </p>
        <p class="text-base leading-relaxed">
          Our vision is to become a global leader in financial consulting, recognized for transforming businesses
          through strategic, data-driven solutions. We aim to foster a future businesses of all sizes can access the
          financial expertise.
        </p>
        <ul class="list-disc pl-5 space-y-2 text-xl">
          <li>Client-Focused Solutions and Results</li>
          <li>Flexible, Value Driven Approach</li>
          <li>Warning of updated legal risks for customers</li>
          <li>A team of experienced and highly specialized</li>
        </ul>
        <button class="mt-6 px-10 py-3 bg-green-50 text-green-800 rounded-lg shadow-md  transition">
          Learn More
        </button>
      </div>
      <div>
        <img src="./assets/mission-img1.png" alt="Mission illustration" class="w-full rounded-xl shadow-lg">
      </div>
    </div>

    <!-- Tab 3 -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 px-6 md:px-[120px] py-12 items-center hidden default2">
      <div class="space-y-4">
        <h2 class="text-5xl font-bold">Our Finazze</h2>
        <p class="text-base leading-relaxed">
          Our mission is to empower businesses with innovative financial strategies that drive sustainable growth &
          long-term success. We are committed to providing tailored solutions that address the unique challenges of each
          client, ensuring.
        </p>
        <p class="text-base leading-relaxed">
          Our vision is to become a global leader in financial consulting, recognized for transforming businesses
          through strategic, data-driven solutions. We aim to foster a future businesses of all sizes can access the
          financial expertise.
        </p>
        <ul class="list-disc pl-5 space-y-2 text-xl">
          <li>Client-Focused Solutions and Results</li>
          <li>Flexible, Value Driven Approach</li>
          <li>Warning of updated legal risks for customers</li>
          <li>A team of experienced and highly specialized</li>
        </ul>
        <button class="mt-6 px-10 py-3 bg-green-50 text-green-800 rounded-lg shadow-md transition">
          Learn More
        </button>
      </div>
      <div>
        <img src="./assets/mission-img1.png" alt="Mission illustration" class="w-full rounded-xl shadow-lg">
      </div>
    </div>

  </div>
  <script>
    const target1 = document.getElementById('target1');
    target1.classList.add('active:bg-green-800');
    target1.classList.add('active:text-white');
    const target2 = document.getElementById('target2');
    target2.classList.add('active:bg-green-800');
    target2.classList.add('active:text-white');
    const target3 = document.getElementById('target3');
    target3.classList.add('active:bg-green-800');
    target3.classList.add('active:text-white');

    const tab1 = document.querySelector('.default');
    const tab2 = document.querySelector('.default1');
    const tab3 = document.querySelector('.default2');

    function hideAll() {
      tab1.classList.add('hidden');
      tab2.classList.add('hidden');
      tab3.classList.add('hidden');
    }

    function showTab(tab) {
      hideAll();
      tab.classList.remove('hidden');
    }

    target1.addEventListener('click', () => showTab(tab1));
    target2.addEventListener('click', () => showTab(tab2));
    target3.addEventListener('click', () => showTab(tab3));

    showTab(tab1);
  </script>

  <?php
  include('footer.php')
  ?>