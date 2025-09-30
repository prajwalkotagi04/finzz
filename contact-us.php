<?php
$page = "Contact Us";
include('navbar.html');
include('Breadcrumb.php');
?>

<div class="grid grid-cols-1 md:grid-cols-2 px-6 md:px-20 gap-10 py-10">
    <!-- Google Map -->
    <div>
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d61812.54911225332!2d78.78834367253803!3d14.468356416436976!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bb37210d4f26f87%3A0xaf158859a18a02a0!2sKadapa%2C%20Andhra%20Pradesh!5e0!3m2!1sen!2sin!4v1759216232377!5m2!1sen!2sin"
        width="100%" height="650" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>

    <!-- Contact Form -->
    <div>
      <h4 class="text-sm px-4 py-2 bg-blue-50 text-green-600 w-fit rounded-lg mb-4">CONTACT US</h4>
      <h2 class="text-4xl md:text-5xl font-bold mb-4">Your Success Starts with a Conversation</h2>
      <p class="text-gray-600 mb-6">
        We believe that informed clients make better financial decisions. As part of our service, we'll provide
        educational resources and workshops to help.
      </p>

      <form action="contact.php" method="post" class="space-y-4">
        <div class="flex flex-col md:flex-row gap-4">
          <input type="text" name="firstname" placeholder="First Name"
            class="w-full md:w-1/2 border p-3 rounded-lg focus:ring focus:ring-blue-200" required>
          <input type="text" name="lastname" placeholder="Last Name"
            class="w-full md:w-1/2 border p-3 rounded-lg focus:ring focus:ring-blue-200" required>
        </div>
        <div class="flex flex-col md:flex-row gap-4">
          <input type="email" name="email" placeholder="Your Email"
            class="w-full md:w-1/2 border p-3 rounded-lg focus:ring focus:ring-blue-200" required>
          <input type="text" name="phone" placeholder="Your Phone Number"
            class="w-full md:w-1/2 border p-3 rounded-lg focus:ring focus:ring-blue-200" required>
        </div>
        <input type="text" name="subject" placeholder="Subject"
          class="w-full border p-3 rounded-lg focus:ring focus:ring-blue-200" required>
        <textarea name="message" placeholder="How can we help you?*" rows="5"
          class="w-full border p-3 rounded-lg focus:ring focus:ring-blue-200" required></textarea>

        <button type="submit"
          class="bg-green-800 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition">Send Message</button>
      </form>
    </div>
  </div>



  <div class="px-[100px] py-10">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 ">

      <!-- Contact Card 1 -->
      <div class="bg-blue-50 p-6 rounded-lg shadow flex flex-col items-start gap-4">
        <div class="flex items-center gap-4">
          <!-- Icon -->
           <div class="p-[10px] rounded-lg bg-black">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" class="w-12 h-12 text-white ">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M20.25 3.75v4.5m0-4.5h-4.5m4.5 0-6 6m3 12c-8.284 0-15-6.716-15-15V4.5A2.25 2.25 0 0 1 4.5 2.25h1.372c.516 0 .966.351 1.091.852l1.106 4.423c.11.44-.054.902-.417 1.173l-1.293.97a1.062 1.062 0 0 0-.38 1.21 12.035 12.035 0 0 0 7.143 7.143c.441.162.928-.004 1.21-.38l.97-1.293a1.125 1.125 0 0 1 1.173-.417l4.423 1.106c.5.125.852.575.852 1.091V19.5a2.25 2.25 0 0 1-2.25 2.25h-2.25Z" />
          </svg>
          </div>


          <!-- Text -->
          <div>
            <p class="text-md text-gray-600">24/7 Service</p>
            <h3 class="text-lg font-bold text-gray-800">Call Us Today</h3>
          </div>
        </div>
        

        <!-- Phone Numbers -->
        <div class="text-gray-700">
          <p class="text-lg">+00 123 456 789<br>+00 987 654 321</p>
        </div>
      </div>


      <!-- Contact Card 2 -->
      <div class="bg-blue-50 p-6 rounded-lg shadow flex flex-col items-start gap-4">
        <div class="flex items-center gap-4">
          <!-- Icon -->
           <div class="p-[10px] rounded-lg bg-black">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" class="w-12 h-12 text-white">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
          </svg>

           </div>

          <!-- Text -->
          <div>
            <p class="text-md text-gray-600">Drop Line</p>
            <h3 class="text-lg font-bold text-gray-800">Mail Information</h3>
          </div>
        </div>

        <!-- Phone Numbers -->
        <div class="text-gray-700">
          <p class="text-lg">+00 123 456 789<br>+00 987 654 321</p>
        </div>
      </div>


      <!-- Contact Card 3 -->
      <div class="bg-blue-50 p-6 rounded-lg shadow flex flex-col items-start gap-4">
        <div class="flex items-center gap-4">
          <!-- Icon -->
          <div class="p-[10px] rounded-lg bg-black">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
              stroke="currentColor" class="w-12 h-12 text-white">
               <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
              <path stroke-linecap="round" stroke-linejoin="round"
               d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
            </svg>
          </div>
          <div>
            <p class="text-md text-gray-600">Address</p>
            <h3 class="text-lg font-bold text-gray-800">Our Location</h3>
          </div>
        </div>

        <div class="text-gray-700">
          <p class="text-lg">+00 123 456 789<br>+00 987 654 321</p>
        </div>
      </div>



    </div>
  </div>


<?php
include('footer.php');
?>