<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Complaint Management System</title>

   <!-- Bootstrap CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
   <link rel="stylesheet" href="style.css">

   <!-- FontAwesome for icons -->
   <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

   <style>
      /* Custom CSS */

      * {
         margin: 0;
         padding: 0;
         box-sizing: border-box;

      }

      ul {
         list-style: none;
         padding: 0;
         margin: 0;
         gap: 10px;
         text-align: center;
         width: 100%;
      }


      body {
         font-family: Arial, sans-serif;
         background-color: #f8f9fa;
      }

      .header {
         background-color: #f8f9fa;
         width: 100%;
         height: 100%;
         padding: 10px 0;
      }

      .header-menu a {
         color: black;
         padding: 10px 20px;
         text-decoration: none;
         font-weight: bold;
      }

      .header-menu a:hover {
         text-decoration: underline;
         color: #28a745;
         transition: background-color 0.3s;
      }


      .image-container {
         text-align: center;
         margin-top: 20px;
      }

      .im {
         max-width: 100%;
         height: auto;
      }

      .imgtxt {
         font-size: 90px;
         font-weight: bold;
         text-align: center;
         margin-top: 100px;
         color: #565656ff;
         width: 100%;
      }

      .marquee-container {
         width: 100%;
         overflow: hidden;
         white-space: nowrap;
      }

      #marquee-text {
         display: inline-block;
         color: #ffffffff;
         font-weight: bold;
         font-size: 80px;
         animation: marquee 10s linear infinite;
      }

      @keyframes marquee {
         0% {
            transform: translateX(100%);
         }

         100% {
            transform: translateX(-100%);
         }
      }


      /* News, Events, Notice Board */
      .main-section {
         margin-top: 40px;
      }

      .main-section h2 {
         text-align: center;
         margin-bottom: 20px;
         color: #28a745;
      }

      .event {
         margin-bottom: 30px;
      }

      .event marquee {
         font-size: 16px;
      }

      /* Gallery */
      .gallery img {
         min-width: 100%;
         height: auto;
         margin: 10px;
         border-radius: 10px;
         transition: transform 0.3s ease-in-out;
      }

      .gallery img:hover {
         transform: scale(1.1);
         /* Adds a zoom-in effect on hover */
      }

      .gallery {
         display: grid;
         grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
         /* Increased image size */
         gap: 20px;
         /* Increased gap between images */
         padding: 20px 0;
      }

      /* Footer */
      .footer {
         background-color: #343a40;
         color: white;
         padding: 30px 0;
      }

      .footer-sect h2 {
         font-size: 22px;
         margin-bottom: 20px;
      }

      .footer-sect p,
      .footer-contact li {
         font-size: 14px;
      }

      .footer-menu a {
         color: white;
         text-decoration: none;
      }

      .footer-menu a:hover {
         text-decoration: underline;
      }

      /* Media Queries */
      @media (max-width: 768px) {
         .header-menu {
            display: flex;
            flex-direction: column;
            align-items: center;
         }

         .header-menu a {
            padding: 12px;
         }

         .imgtxt {
            font-size: 24px;
         }
      }

      @media (max-width: 480px) {
         .footer-sect {
            text-align: center;
         }

         .gallery {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            /* Adjust for smaller screens */
         }
      }
   </style>
</head>

<body>

   <!-- Header Section -->
   <div class="header">
      <div class="container">
         <div class="header-menu d-flex justify-content-between">
            <a href="#">Home</a>
            <a href="about.php">About</a>
            <a href="signuploginn.php">Register</a>
            <a href="index.php">Admin</a>
            <a href="logout.php">Logout</a>
            <a href="contact.php">Contact</a>
         </div>
      </div>
   </div>

   <!-- Image Container Section -->
   <div class="image-container">
      <img src="image1.jpg" class="im" alt="Main Image">
   </div>

   <!-- Welcome Text -->
   <div class="imgtxt text-bold">
      <div class="marquee-container">
         <p id="marquee-text">Welcome to the College Complaint Management</p>
      </div>
   </div>

   <!-- News, Event, Notice Board Section -->
   <div class="container main-section">
      <div class="event">
         <h2>Campus News</h2>
         <marquee direction="up" scrollamount="7" style="height: 400px;">
            <ul>
               <li>Welcome to the Best Private University in MP</li>
               <li>Many desktop publishing packages now use Lorem Ipsum</li>
               <li>Stay updated with the latest news from campus</li>
            </ul>
         </marquee>
      </div>

      <div class="event">
         <h2>Upcoming Events</h2>
         <marquee direction="up" scrollamount="7" style="height: 400px;">
            <ul>
               <li>Annual Sports Event - 20th Nov</li>
               <li>Tech Symposium - 5th Dec</li>
               <li>Cultural Fest - 15th Jan</li>
            </ul>
         </marquee>
      </div>

      <div class="event">
         <h2>Notice Boards</h2>
         <marquee direction="up" scrollamount="7" style="height: 400px;">
            <ul>
               <li>All students are requested to attend the orientation session</li>
               <li>Final exams will begin from 10th December</li>
            </ul>
         </marquee>
      </div>
   </div>

   <!-- Gallery Section -->
   <div class="container gallery">
      <h2 class="heading">Gallery</h2>
      <img src="img2.jpg" alt="Gallery Image">
      <img src="img7.jpg" alt="Gallery Image">
      <img src="img3.jpg" alt="Gallery Image">
      <img src="img3.webp" alt="Gallery Image">
      <img src="img10.jpg" alt="Gallery Image">
      <img src="img5.jpg" alt="Gallery Image">
      <img src="img9.webp" alt="Gallery Image">
      <img src="img2.jpg" alt="Gallery Image">
   </div>

   <!-- Placement Section -->
   <div class="container main-section">
      <h2 class="heading">Placement</h2>
      <marquee direction="left" scrollamount="10">
         <img src="com-1.jpg" alt="Placement Image">
         <img src="com-3.jpg" alt="Placement Image">
         <img src="com-4.jpg" alt="Placement Image">
         <img src="com-5.png" alt="Placement Image">
         <img src="com-12.jpg" alt="Placement Image">
      </marquee>
   </div>

   <!-- Footer Section -->
   <div class="footer">
      <div class="container d-flex justify-content-between">
         <div class="footer-sect">
            <h2>ESEC</h2>
            <p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical
               Latin literature from 45 BC, making it over 2000 years old.</p>
            <i class="fab fa-instagram"></i>
         </div>

         <div class="footer-sect">
            <h2>Quick Links</h2>
            <ul class="footer-menu">
               <li><a href="#">Home</a></li>
               <li><a href="about.php">About us</a></li>
               <li><a href="#">Event</a></li>
               <li><a href="#">Gallery</a></li>
               <li><a href="#">Contact Us</a></li>
            </ul>
         </div>

         <div class="footer-sect">
            <h2>Contact Info</h2>
            <ul class="footer-contact">
               <li><b>Email :</b> reply@eseceducation.com</li>
               <li><b>Call :</b> +91 -123 456 7890</li>
               <li><b>Website :</b> https://www.esec.com</li>
            </ul>
         </div>
      </div>
   </div>

   <!-- Bootstrap JS and dependencies -->
   <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>

</html>