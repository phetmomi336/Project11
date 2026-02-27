<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Professional Landing Page</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!--ลิ้งค์ cdnของตัว jquery ตัวเลื่อนของภาพ-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script><!--ลิ่งเชื่อมไป owlcarousel2 ตัวเบสิกเเบบเลื่อน-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.css" integrity="sha512-OTcub78R3msOCtY3Tc6FzeDJ8N9qvQn1Ph49ou13xgA9VsH9+LRxoFU6EqLhW4+PKRfU+/HReXmSZXHEkpYoOA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!--ลิ้งค์ cdnของตัว jquery ตัวเลื่อนของภาพ-->
  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>

    <style>
    .owl-carousel .item {
      width: 340px;
      padding: 0;
    }

    .owl-carousel img {
      height: 290px;
      object-fit: cover;
    }
  </style>

    
</head>
<body class="bg-[#181a1e] text-white">

    

  <div class="">
    <!-- Navbar -->
  <nav class="max-w-7xl mx-auto px-6 py-6 flex justify-between items-center">
    <div class="text-xl font-bold tracking-tight">
      Mushroom<span class="text-orange-500 ml-2">Project</span>
    </div>
    <div class="space-x-6 hidden md:block">
      <a href="../projectPhet/home.php" class="hover:text-orange-500">home</a>
      <a href="../projectPhet/login.php" class="hover:text-orange-500">login</a>
      <a href="../projectPhet/register.php" class="hover:text-orange-500">sign up</a>
      
    </div>
  </nav>

  <div class="w-screen h-screen absolute">
            <video src="../photo/12182831-uhd_3840_2160_24fps.mp4 " muted loop autoplay></video>
            
        </div>

  <!-- Hero Section -->
  <section class="max-w-7xl mx-auto px-6 py-14 text-center relative">
    <h1 class="text-4xl md:text-6xl font-bold leading-tight">
      ยินดีต้อนรับเข้าสู่เว็บไซต์<br>
      <span class="text-orange-500 ">เเนะนำองประกอบคอมพิวเตอร์</span>
    </h1>

    <p class="mt-6 text-lg text-gray-400 max-w-2xl mx-auto">
     This website was created to help you gain basic knowledge about computers.
    </p>

    <!-- Input Box -->
    <div class="mt-10 flex flex-col md:flex-row justify-center gap-4">
      
      
        <a href="../projectPhet/login.php" class="">
            <button class="px-8 py-4 rounded-xl bg-orange-500 text-white font-semibold hover:bg-orange-600 transition  hover:scale-105 traslate-all duration-700 ease-in-out">Login now</button>
        </a>
      
      
        <a href="../projectPhet/home.php" class=""><button class="px-20 py-4 rounded-xl bg-orange-500 text-white font-semibold hover:bg-orange-600 transition hover:scale-105 traslate-all duration-700 ease-in-out">Go Home</button></a>
      
      <a href="../projectPhet/register.php" class="">
        <button class="px-8 py-4 rounded-xl bg-orange-500 text-white font-semibold hover:bg-orange-600 transition hover:scale-105 traslate-all duration-700 ease-in-out">Sign up now</button>
      </a>
    </div>

    <!-- Suggestions -->
    <div class="mt-12">
      <div class="flex flex-wrap justify-center gap-3">
        <span class="px-4 py-2 rounded-full bg-black shadow text-sm"><i class="fa-solid fa-globe mr-1 text-orange-500"></i> ความรู้พื้นฐานเกี่ยวกับคอมพิวเตอร์</span>
        <span class="px-4 py-2 rounded-full bg-black shadow text-sm"><i class="fa-solid fa-gamepad mr-1 text-orange-500"></i> ความต้องการในการใช้งาน</span>
        <span class="px-4 py-2 rounded-full bg-black shadow text-sm"><i class="fa-solid fa-tag mr-1 text-orange-500"></i> ข้อดีข้อเสีย</span>
        <span class="px-4 py-2 rounded-full bg-black shadow text-sm"><i class="fa-solid fa-money-bill mr-1 text-orange-500"></i> ราคาโดยประมาณ</span>
        <span class="px-4 py-2 rounded-full bg-black shadow text-sm"><i class="fa-solid fa-layer-group mr-1 text-orange-500"></i> ซื้อคอมได้อย่างมั่นใจ</span>
      </div>
    </div>
  </section>

    
  

    <section class="px-12  ">    
                        
                        
                    <div class="">
                            <div class="owl-carousel owl-theme ">
                                
                                <!-- box1 section  -->
                                    <a href="../cpu/Intel i7-14700KF.php">
                                        <div class="item   mr-3">
                                            <section class="item bg-zinc-800/[0.5] cursor-pointer overflow-hidden rounded-lg hover:scale-105 traslate-all duration-700 ease-in-out">
                                                    
                                                <div>
                                                    <img 
                                                    class="object-cover "
                                                    src="../photo/cpu/Intel  i7-14700KF.png" alt="">
                                                </div>

                                                <div class="p-1.5">
                                                    <section class="flex justify-between">
                                                        <div class="flex space-x-4">
                                                            <i class="fa-regular fa-circle-play"></i>
                                                            <i class="fa-solid fa-bell"></i>
                                                        </div>

                                                        <div class="mr-2">
                                                            <i class="fa-solid fa-bars"></i>
                                                        </div>

                                                    </section>

                                                    <p><span class="text-green-500">INTEL </span>: CORE I7-14700KF</p>
                                                    <P>3.4GHz  20C  28T</P>

                                                </div>

                                            </section>                        
                                    </div>
                                    </a>
                                <!-- box1 section  -->
                                    
                                <!-- box2 section  -->
                                    <a href="../mainboard/ASUS PRIME B760M.php">
                                        <div class="item   mr-3">
                                            <section class="item bg-zinc-800/[0.5] cursor-pointer overflow-hidden rounded-lg hover:scale-105 traslate-all duration-700 ease-in-out">
                                                    
                                                <div>
                                                    <img 
                                                    class="object-cover "
                                                    src="../photo/MAINBOARD/MAINBOARD (1700) ASUS PRIME B760M-A.png" alt="">
                                                </div>

                                                <div class="p-1.5">
                                                    <section class="flex justify-between">
                                                        <div class="flex space-x-4">
                                                            <i class="fa-regular fa-circle-play"></i>
                                                            <i class="fa-solid fa-bell"></i>
                                                        </div>

                                                        <div class="mr-2">
                                                            <i class="fa-solid fa-bars"></i>
                                                        </div>

                                                    </section>

                                                    <p><span class="text-green-500">ASUS </span>: 1700 ASUS</p>
                                                    <P>PRIME B760M-A</P>

                                                </div>

                                            </section>                        
                                        </div>
                                    </a>
                                <!-- box2 section  -->
                                    
                                <!-- box3 section  -->
                                    <a href="../gpu/XFX SWIFT RADEON RX 9060 XT OC WHITE - 16GB GDDR6 (RX-96TS316W7) (3Y).php">
                                        <div class="item   mr-3">
                                            <section class="item bg-zinc-800/[0.5] cursor-pointer overflow-hidden rounded-lg hover:scale-105 traslate-all duration-700 ease-in-out">
                                                    
                                                <div>
                                                    <img 
                                                    class="object-cover "
                                                    src="../photo/VGA2/VGA XFX SWIFT RADEON RX 9060 XT OC WHITE - 16GB GDDR6 (RX-96TS316W7) (3Y).png" alt="">
                                                </div>

                                                <div class="p-1.5">
                                                    <section class="flex justify-between">
                                                        <div class="flex space-x-4">
                                                            <i class="fa-regular fa-circle-play"></i>
                                                            <i class="fa-solid fa-bell"></i>
                                                        </div>

                                                        <div class="mr-2">
                                                            <i class="fa-solid fa-bars"></i>
                                                        </div>

                                                    </section>

                                                    <p><span class="text-red-500">XFX </span>: RX 9060 XT OC</p>
                                                    <P>WHITE - 16GB GDDR6</P>

                                                </div>

                                            </section>                        
                                        </div>
                                    </a>
                                <!-- box3 section  -->
                                    
                                <!-- box4 section  -->
                                    <a href="../ram/PREDATOR VESTA II RGB 32GB (16x2) DDR5 6000MHz SILVER (BL.9BWWR.653) (LT).php">
                                        <div class="item   mr-3">
                                            <section class="item bg-zinc-800/[0.5] cursor-pointer overflow-hidden rounded-lg hover:scale-105 traslate-all duration-700 ease-in-out">
                                                    
                                                <div>
                                                    <img 
                                                    class="object-cover "
                                                    src="../photo/RAM/RAM PREDATOR VESTA II RGB 32GB (16x2) DDR5 6000MHz SILVER (BL.9BWWR.653) (LT).png" alt="">
                                                </div>

                                                <div class="p-1.5">
                                                    <section class="flex justify-between">
                                                        <div class="flex space-x-4">
                                                            <i class="fa-regular fa-circle-play"></i>
                                                            <i class="fa-solid fa-bell"></i>
                                                        </div>

                                                        <div class="mr-2">
                                                            <i class="fa-solid fa-bars"></i>
                                                        </div>

                                                    </section>

                                                    <p><span class="text-white">PREDATOR </span>: VESTA II RGB</p>
                                                    <P>(16x2) DDR5 6000MHz</P>

                                                </div>

                                            </section>                        
                                        </div>
                                    </a>
                                <!-- box4 section  -->
                                    
                                <!-- box5 section  -->
                                    <a href="../m.2/LEXAR2TB.php">
                                        <div class="item   mr-3">
                                            <section class="item bg-zinc-800/[0.5] cursor-pointer overflow-hidden rounded-lg hover:scale-105 traslate-all duration-700 ease-in-out">
                                                    
                                                <div>
                                                    <img 
                                                    class="object-cover "
                                                    src="../photo/M2/ChatGPT Image Nov 2, 2025, 10_59_40 PM.png" alt="">
                                                </div>

                                                <div class="p-1.5">
                                                    <section class="flex justify-between">
                                                        <div class="flex space-x-4">
                                                            <i class="fa-regular fa-circle-play"></i>
                                                            <i class="fa-solid fa-bell"></i>
                                                        </div>

                                                        <div class="mr-2">
                                                            <i class="fa-solid fa-bars"></i>
                                                        </div>

                                                    </section>

                                                    <p><span class="text-gray-200">LEXAR </span>: NQ790 2TB</p>
                                                    <P>PCIe/NVMe GEN4x4</P>

                                                </div>

                                            </section>                        
                                        </div>
                                    </a>
                                <!-- box5 section  -->
                                    
                                <!-- box6 section  -->
                                    <a href="../monitor/LENOVE.php">
                                        <div class="item   mr-3">
                                            <section class="item bg-zinc-800/[0.5] cursor-pointer overflow-hidden rounded-lg hover:scale-105 traslate-all duration-700 ease-in-out">
                                                    
                                                <div>
                                                    <img 
                                                    class="object-cover h-[221px] "
                                                    src="../photo/MONITOR/MONITOR LENOVO L22-4E – 21.5 IPS FHD 100Hz.png" alt="">
                                                </div>

                                                <div class="p-1.5">
                                                    <section class="flex justify-between">
                                                        <div class="flex space-x-4">
                                                            <i class="fa-regular fa-circle-play"></i>
                                                            <i class="fa-solid fa-bell"></i>
                                                        </div>

                                                        <div class="mr-2">
                                                            <i class="fa-solid fa-bars"></i>
                                                        </div>

                                                    </section>

                                                    <p><span class="text-green-500">LENOVO </span>: L22-4E – 21.5"</p>
                                                    <P>IPS FHD 100Hz</P>

                                                </div>

                                            </section>
                                        </div>
                                   </a>
                                <!-- box6 section  -->

                    </div>
                        <!-- CPU section  -->
    </section>
  </div>
    
    
    
    
    <script>
$('.owl-carousel').owlCarousel({
  loop: true,
  margin: 10,
  nav: false,
  dots: false,

  autoplay: true,          //  เลื่อนอัตโนมัติ
  autoplayTimeout: 3000,   //  ทุก 3 วิ
  autoplayHoverPause: true, //  เอาเมาส์ชี้แล้วหยุด
  smartSpeed: 1500,

  responsive:{
    0:{ items:1 },
    600:{ items:3 },
    1000:{ items:5 }
  }
});
</script>


  
</body>
</html>