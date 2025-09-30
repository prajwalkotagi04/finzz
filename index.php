<?php
    include "navbar.html";
?>

<div class="relative w-full overflow-hidden">
    <!-- Slides Container -->
    <div id="carousel" class="flex transition-transform duration-500">
        <!-- Slide 1 -->
        <div class="w-full h-[600px] flex-shrink-0 relative bg-cover bg-center"
            style="background-image: url(./assets/hero-img4.png);">
            <div class="absolute inset-0 bg-black bg-opacity-50 bg-cover bg-center"
                style="background-image: url(./assets/bg6.png);"></div>
            <div class="relative max-w-2xl text-white space-y-6 z-10 px-8 flex flex-col justify-center h-full">
                <h4 class="text-lg font-semibold uppercase">Expert Insights to Drive Business</h4>
                <h2 class="text-4xl font-bold leading-snug">Achieve Your Goals With Tailored Business Consulting Services</h2>
                <p class="text-lg">Unlocking your business's potential starts with expert guidance. Our consultants at Advicx bring years of industry experience.</p>
                <div class="flex items-center gap-4 mt-4">
                    <button
                        class="bg-orange-600 text-white px-6 py-3 rounded-lg hover:bg-orange-700 transition focus:outline-none focus:ring-2 focus:ring-orange-400">Get
                        Expert Advice Now</button>
                    <div class="bg-orange-600 p-2 rounded-full w-12 h-12 flex items-center justify-center">
                        <img src="./assets/up-right-arrow.png" alt="up-right-arrow" class="w-6 h-6">
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="w-full h-[600px] flex-shrink-0 relative bg-cover bg-center"
            style="background-image: url(./assets/hero-img4.png);">
            <div class="absolute inset-0 bg-black bg-opacity-50 bg-cover bg-center"
                style="background-image: url(./assets/bg6.png);"></div>
            <div class="relative max-w-2xl text-white space-y-6 z-10 px-8 flex flex-col justify-center h-full">
                <h4 class="text-lg font-semibold uppercase">Expert Insights to Drive Business</h4>
                <h2 class="text-4xl font-bold leading-snug">Achieve Your Goals With Tailored Business Consulting Services</h2>
                <p class="text-lg">Unlocking your business's potential starts with expert guidance. Our consultants at Advicx bring years of industry experience.</p>
                <div class="flex items-center gap-4 mt-4">
                    <button
                        class="bg-orange-600 text-white px-6 py-3 rounded-lg hover:bg-orange-700 transition focus:outline-none focus:ring-2 focus:ring-orange-400">Get
                        Expert Advice Now</button>
                    <div class="bg-orange-600 p-2 rounded-full w-12 h-12 flex items-center justify-center">
                        <img src="./assets/up-right-arrow.png" alt="up-right-arrow" class="w-6 h-6">
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="w-full h-[600px] flex-shrink-0 relative bg-cover bg-center"
            style="background-image: url(./assets/hero-img4.png);">
            <div class="absolute inset-0 bg-black bg-opacity-50 bg-cover bg-center"
                style="background-image: url(./assets/bg6.png);"></div>
            <div class="relative max-w-2xl text-white space-y-6 z-10 px-8 flex flex-col justify-center h-full">
                <h4 class="text-lg font-semibold uppercase">Expert Insights to Drive Business</h4>
                <h2 class="text-4xl font-bold leading-snug">Achieve Your Goals With Tailored Business Consulting Services</h2>
                <p class="text-lg">Unlocking your business's potential starts with expert guidance. Our consultants at Advicx bring years of industry experience.</p>
                <div class="flex items-center gap-4 mt-4">
                    <button
                        class="bg-orange-600 text-white px-6 py-3 rounded-lg hover:bg-orange-700 transition focus:outline-none focus:ring-2 focus:ring-orange-400">Get
                        Expert Advice Now</button>
                    <div class="bg-orange-600 p-2 rounded-full w-12 h-12 flex items-center justify-center">
                        <img src="./assets/up-right-arrow.png" alt="up-right-arrow" class="w-6 h-6">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Controls -->
    <button id="prev" class="absolute right-4 top-1/2 -translate-y-1/2 bg-black bg-opacity-50 text-white p-5 rounded-full">&#10094;</button>
    <button id="next" class="absolute right-4 top-1/3 -translate-y-1/2 bg-black bg-opacity-50 text-white p-5 rounded-full">&#10095;</button>
</div>
<script>
// Carosel
const carousel = document.getElementById('carousel');
const slides = carousel.children;
let index = 0;

document.getElementById('next').addEventListener('click', () => {
    index = (index + 1) % slides.length;
    carousel.style.transform = `translateX(-${index * 100}%)`;
});

document.getElementById('prev').addEventListener('click', () => {
    index = (index - 1 + slides.length) % slides.length;
    carousel.style.transform = `translateX(-${index * 100}%)`;
});
</script>


<div class="flex flex-col md:flex-row items-center justify-center py-20 px-6 gap-8 max-w-10xl mx-auto">
    <!-- Left Images -->
    <div class="flex gap-4">
      <img src="./assets/about-img7.png" alt="ab"
        class="max-w-[420px] h-auto object-cover rounded-lg shadow-md self-start">
      <img src="./assets/about-img8.png" alt="ab1"
        class="max-w-[420px] h-auto object-cover rounded-lg shadow-md self-end mt-10">
    </div>

    <!-- Right Content -->
    <div class="bg-white shadow-lg rounded-2xl p-8 max-w-lg">
      <h4 class="text-orange-600 font-semibold text-sm uppercase tracking-wide">Why Choose Us</h4>
      <h2 class="text-2xl md:text-4xl font-bold mt-2 mb-4 leading-snug">
        Decades of Experience <br> Focused on Your Business
      </h2>
      <p class="text-gray-600 leading-relaxed">
        We offer tailored advice services designed to navigate the complexities of finance with confidence.
        Our mission is simple: to be your trusted partner in achieving sustainable growth and financial success.
      </p>

      <!-- Buttons -->
      <div class="flex items-center gap-4 mt-6">
        <button
          class="bg-orange-600 text-white px-6 py-3 rounded-lg hover:bg-orange-700 transition focus:outline-none focus:ring-2 focus:ring-orange-400">
          Get Expert Advice Now
        </button>
        <div class="bg-orange-600 p-3 rounded-full w-12 h-12 flex items-center justify-center">
          <img src="./assets/up-right-arrow.png" alt="up-right-arrow" class="w-5 h-5 invert">
        </div>
      </div>
    </div>
  </div>


<!-- Slider -->
 <div class="bg-yellow-50">
 <div class="px-10 py-20">
        <div>
            <h3 class="text-xl ">OUR SERVICE</h3>
        </div>
        <div class="flex justify-between">
            <div>
                <h2 class="text-5xl font-bold">Professional Services for<br>
                    Business Success</h2>
            </div>
            <!-- <div class="flex space-x-2">
                <img src="./assets/left-chevron.png" alt="left"
                    class="rounded-lg bg-orange-200 w-10 h-10 hover:bg-orange-500  p-2">
                <img src="./assets/right-chevron.png" alt="right"
                    class="rounded-lg bg-orange-200 w-10 h-10 hover:bg-orange-500  p-2">
            </div> -->
        </div>

        <!-- Card -->
        <div class="relative gap-4 flex w-full h-[410px] mt-12">
            <div class="relative shadow w-[330px] h-[390px] overflow-hidden group rounded-lg bg-white">
                <!-- Default image -->
                <img src="./assets/about-img7.png" alt="about" class="w-full h-[320px] px-3 py-3 rounded-lg">

                <!-- Default text -->
                <div class="absolute bottom-2 left-1/2 -translate-x-1/2 text-center">
                    <img src="./assets/logo1.png" alt="icons" class="w-10 rounded-full mx-auto">
                    <h3 class="text-center font-semibold">Financial Growth</h3>
                </div>

                <!-- Hover overlay (image + text together) -->
                <div
                    class="absolute bottom-[-150%] left-0 w-full h-full bg-white transition-all duration-500 ease-in-out group-hover:bottom-0 flex flex-col items-center justify-center ">
                    <img src="./assets/about-img8.png" alt="hover-img"
                        class="w-full h-[420px] object-cover rounded-lg mb-3">
                    <p class="absolute text-center text-md p-6 text-white">
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur blanditiis iste excepturi
                        obcaecati.
                    </p>
                </div>
            </div>
            <div class="relative shadow w-[330px] h-[390px] overflow-hidden group rounded-lg bg-white">
                <!-- Default image -->
                <img src="./assets/about-img7.png" alt="about" class="w-full h-[320px] px-3 py-3 rounded-lg">

                <!-- Default text -->
                <div class="absolute bottom-2 left-1/2 -translate-x-1/2 text-center">
                    <img src="./assets/logo1.png" alt="icons" class="w-10 rounded-full mx-auto">
                    <h3 class="text-center font-semibold">Financial Growth</h3>
                </div>

                <!-- Hover overlay (image + text together) -->
                <div
                    class="absolute bottom-[-150%] left-0 w-full h-full bg-white transition-all duration-500 ease-in-out group-hover:bottom-0 flex flex-col items-center justify-center ">
                    <img src="./assets/about-img8.png" alt="hover-img"
                        class="w-full h-[420px] object-cover rounded-lg mb-3">
                    <p class="absolute text-center text-md p-6 text-white">
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur blanditiis iste excepturi
                        obcaecati.
                    </p>
                </div>
            </div>
            <div class="relative shadow w-[330px] h-[390px] overflow-hidden group rounded-lg bg-white">
                <!-- Default image -->
                <img src="./assets/about-img7.png" alt="about" class="w-full h-[320px] px-3 py-3 rounded-lg">

                <!-- Default text -->
                <div class="absolute bottom-2 left-1/2 -translate-x-1/2 text-center">
                    <img src="./assets/logo1.png" alt="icons" class="w-10 rounded-full mx-auto">
                    <h3 class="text-center font-semibold">Financial Growth</h3>
                </div>

                <!-- Hover overlay (image + text together) -->
                <div
                    class="absolute bottom-[-150%] left-0 w-full h-full bg-white transition-all duration-500 ease-in-out group-hover:bottom-0 flex flex-col items-center justify-center ">
                    <img src="./assets/about-img8.png" alt="hover-img"
                        class="w-full h-[420px] object-cover rounded-lg mb-3">
                    <p class="absolute text-center text-md p-6 text-white">
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur blanditiis iste excepturi
                        obcaecati.
                    </p>
                </div>
            </div>
            <div class="relative shadow w-[330px] h-[390px] overflow-hidden group rounded-lg bg-white">
                <!-- Default image -->
                <img src="./assets/about-img7.png" alt="about" class="w-full h-[320px] px-3 py-3 rounded-lg">

                <!-- Default text -->
                <div class="absolute bottom-2 left-1/2 -translate-x-1/2 text-center">
                    <img src="./assets/logo1.png" alt="icons" class="w-10 rounded-full mx-auto">
                    <h3 class="text-center font-semibold">Financial Growth</h3>
                </div>

                <!-- Hover overlay (image + text together) -->
                <div
                    class="absolute bottom-[-150%] left-0 w-full h-full bg-white transition-all duration-500 ease-in-out group-hover:bottom-0 flex flex-col items-center justify-center ">
                    <img src="./assets/about-img8.png" alt="hover-img"
                        class="w-full h-[420px] object-cover rounded-lg mb-3">
                    <p class="absolute text-center text-md p-6 text-white">
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur blanditiis iste excepturi
                        obcaecati.
                    </p>
                </div>
            </div>
            

        </div>

    </div>

    </div>


</div>


<div class="bg-gray-50 flex justify-center">
  <div class="py-20 max-w-6xl px-6">
    
    <!-- Section Header -->
    <h5 class="text-center font-bold p-2 rounded-lg w-[230px] bg-orange-200 mx-auto">
      How it works
    </h5>
    <h1 class="text-center text-4xl font-bold mt-4">
      From Strategy to Execution
    </h1>

    <!-- Steps -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mt-12">
      
      <!-- Step 1 -->
      <div class="text-center p-6 bg-white shadow rounded-2xl">
        <div class="flex justify-center mb-4">
          <div class="bg-no-repeat bg-center p-6" style="background-image: url('./assets/elements39.png');">
            <div class="bg-orange-500 p-7 rounded-[50%] m-2 transform transition hover:rotate-[180%] flip">
              <img src="./assets/work-icon4.svg" alt="" class="mx-auto text-orange-600 ">
            </div>

          </div>
        </div>
        <h4 class="font-semibold text-lg">Analysis to Achievement</h4>
        <p class="mt-2 text-gray-600">
          This approach ensures that every decision is data-driven and focused on delivering tangible results, with ongoing support and regular check-ins.
        </p>
      </div>

      <!-- Step 2 -->
      <div class="text-center p-6 bg-white shadow rounded-2xl">
        <div class="flex justify-center mb-4">
          <div class="bg-no-repeat bg-center p-6" style="background-image: url('./assets/elements39.png');">
            <div class="bg-orange-500 p-7 rounded-[50%] m-2 transform transition hover:rotate-[180%] flip">
              <img src="./assets/work-icon4.svg" alt="" class="mx-auto text-orange-600 ">
            </div>

          </div>
        </div>
        <h4 class="font-semibold text-lg">Strategic Roadmap</h4>
        <p class="mt-2 text-gray-600">
          Clear milestones and transparent processes guide your journey from planning to measurable execution.
        </p>
      </div>

      <!-- Step 3 -->
      <div class="text-center p-6 bg-white shadow rounded-2xl">
        <div class="flex justify-center mb-4">
          <div class="bg-no-repeat bg-center p-6" 
               style="background-image: url('./assets/elements39.png');">
               <div class="bg-orange-500 p-7 rounded-[50%] m-2 transform transition hover:rotate-[180%] flip">
<img src="./assets/work-icon4.svg" alt="" class="mx-auto text-orange-600 ">
               </div>
            
          </div>
        </div>
        <h4 class="font-semibold text-lg">Sustainable Growth</h4>
        <p class="mt-2 text-gray-600">
          Long-term success is built on continuous improvement, adapting strategies as your business evolves.
        </p>
      </div>

    </div>
  </div>
</div>


<!-- FAQ -->
 <div class="flex justify-center">
  <div class="py-20 max-w-6xl px-6">

    <!-- Section Header -->
    <h5 class="text-center font-bold p-2 rounded-lg w-[230px] bg-orange-200 mx-auto">
      FAQ
    </h5>
    <h1 class="text-center text-4xl font-bold mt-4">
      Your Questions Answered
    </h1>
    <div class="my-[20px]">
      <div class="w-[1000px] shadow  flex justify-between items-center h-[50px] px-2">
        <h1>How do you determine the right financial strategy for my business?</h1>
        <img src="./assets/down-arrow.png" alt="down" class="w-6 h-6 cursor-pointer arrow">
      </div>
      <div class="w-[1000px] shadow  flex justify-between items-center h-[50px]  py-10 px-4 hidden arrow1" >
        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit.Soluta dolorem velit nisi eum officia molestiae,
          officiis non tempora, ut expedita veritatis ducimus iusto, assumenda necessitatibus earum quis veniam ea
          dolor.</p>
      </div>
    </div>
    <div class="my-[20px]">
      <div class="w-[1000px] shadow  flex justify-between items-center h-[50px] px-2">
        <h1>How do you determine the right financial strategy for my business?</h1>
        <img src="./assets/down-arrow.png" alt="down" class="w-6 h-6 cursor-pointer arrow" >
      </div>
      <div class="w-[1000px] shadow  flex justify-between items-center h-[50px]  py-10 px-4 hidden arrow1">
        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit.Soluta dolorem velit nisi eum officia molestiae,
          officiis non tempora, ut expedita veritatis ducimus iusto, assumenda necessitatibus earum quis veniam ea
          dolor.</p>
      </div>
    </div>
    <div class="my-[20px]">
      <div class="w-[1000px] shadow  flex justify-between items-center h-[50px] px-2">
        <h1>How do you determine the right financial strategy for my business?</h1>
        <img src="./assets/down-arrow.png" alt="down" class="w-6 h-6 cursor-pointer arrow" >
      </div>
      <div class="w-[1000px] shadow  flex justify-between items-center h-[50px]  py-10 px-4 hidden arrow1">
        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit.Soluta dolorem velit nisi eum officia molestiae,
          officiis non tempora, ut expedita veritatis ducimus iusto, assumenda necessitatibus earum quis veniam ea
          dolor.</p>
      </div>
    </div>
   
    <div class="my-[20px]">
      <div class="w-[1000px] shadow  flex justify-between items-center h-[50px] px-2">
        <h1>How do you determine the right financial strategy for my business?</h1>
        <img src="./assets/down-arrow.png" alt="down" class="w-6 h-6 cursor-pointer arrow">
      </div>
      <div class="w-[1000px] shadow  flex justify-between items-center h-[50px]  py-10 px-4 hidden arrow1" >
        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit.Soluta dolorem velit nisi eum officia molestiae,
          officiis non tempora, ut expedita veritatis ducimus iusto, assumenda necessitatibus earum quis veniam ea
          dolor.</p>
      </div>
    </div>
   
    <div class="my-[20px]">
      <div class="w-[1000px] shadow  flex justify-between items-center h-[50px] px-2">
        <h1>How do you determine the right financial strategy for my business?</h1>
        <img src="./assets/down-arrow.png" alt="down" class="w-6 h-6 cursor-pointer arrow">
      </div>
      <div class="w-[1000px] shadow  flex justify-between items-center h-[50px]  py-10 px-4 hidden arrow1">
        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit.Soluta dolorem velit nisi eum officia molestiae,
          officiis non tempora, ut expedita veritatis ducimus iusto, assumenda necessitatibus earum quis veniam ea
          dolor.</p>
      </div>
    </div>
  </div>

 
</div>
<script>
  const arrows = document.querySelectorAll('.arrow');

  arrows.forEach((arrow) => {
    arrow.addEventListener('click', () => {
      const arrow1 = arrow.parentElement.nextElementSibling;
      arrow1.classList.toggle('hidden');
      arrow.classList.toggle('rotate-180')
    });
  });
</script>
<?php
include('footer.php');
?>