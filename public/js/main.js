
// Slick slider initialization===========================//

$(document).ready(function(){
    $('.slider').slick({
      slidesToShow: 4,      // একসাথে 4টা image দেখাবে
      slidesToScroll: 1,    // একসাথে 1টা slide হবে
      autoplay: true,       // auto slide চালু
      autoplaySpeed: 2000,  // প্রতি 2 সেকেন্ডে slide হবে
      infinite: true,       // continuous loop
      arrows: true,         // left-right arrow
      dots: false,          // navigation dots off
      responsive: [
        {
          breakpoint: 1024,
          settings: { slidesToShow: 3 }
        },
        {
          breakpoint: 768,
          settings: { slidesToShow: 2 }
        },
        {
          breakpoint: 480,
          settings: { slidesToShow: 1 }
        }
      ]
    });
  });

//   Slick slider initialization End===========================//

//  subcription popup js start ====================//

  // document.addEventListener('DOMContentLoaded', function () {
  //     // Check if popup should be hidden
  //     if (localStorage.getItem('hideSubscribeModal') === 'true') return;

  //     // Show popup after small delay
  //     setTimeout(function () {
  //       var myModal = new bootstrap.Modal(document.getElementById('subscribeModal'));
  //       myModal.show();
  //     }, 700); // 0.7 second delay

  //     // Handle form submission
  //     document.getElementById('subscribeForm').addEventListener('submit', function (e) {
  //       e.preventDefault();

  //       const email = document.getElementById('subEmail').value.trim();
  //       const dontShow = document.getElementById('dontShowAgain').checked;

  //       if (!email) {
  //         alert("Please enter a valid email address!");
  //         return;
  //       }

  //       // ✅ Optional: save preference
  //       if (dontShow) localStorage.setItem('hideSubscribeModal', 'true');

  //       // ✅ Example: send data to server (you can replace this with real backend call)
  //       console.log("User subscribed with email:", email);

  //       // Close modal after submit
  //       const modalEl = document.getElementById('subscribeModal');
  //       const modalInstance = bootstrap.Modal.getInstance(modalEl);
  //       modalInstance.hide();

  //       alert("✅ Thank you for subscribing!");
  //     });
  //   });

//     //  subcription popup js end =============//


// ================ countdown section start ============//
var endDate = new Date("Dec 31, 2025 23:59:59").getTime();

var timer = setInterval(function() {
    var now = new Date().getTime();
    var distance = endDate - now;

    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

    document.getElementById("days").innerHTML = days < 10 ? "0" + days : days;
    document.getElementById("hours").innerHTML = hours < 10 ? "0" + hours : hours;
    document.getElementById("minutes").innerHTML = minutes < 10 ? "0" + minutes : minutes;
    document.getElementById("seconds").innerHTML = seconds < 10 ? "0" + seconds : seconds;

    if (distance < 0) {
        clearInterval(timer);
        document.querySelector(".countdown-box").innerHTML = "<h3>Offer Expired!</h3>";
    }
}, 1000);

// ================ countdown section end ============//

// blog section start ================//
$(document).ready(function(){
    $('.blog').slick({
      slidesToShow: 3,      // একসাথে 4টা image দেখাবে
      slidesToScroll: 1,    // একসাথে 1টা slide হবে
      autoplay: true,       // auto slide চালু
      autoplaySpeed: 2000,  // প্রতি 2 সেকেন্ডে slide হবে
      infinite: true,       // continuous loop
      arrows: true,         // left-right arrow
      dots: false,          // navigation dots off
      responsive: [
        {
          breakpoint: 1024,
          settings: { slidesToShow: 3 }
        },
        {
          breakpoint: 768,
          settings: { slidesToShow: 2 }
        },
        {
          breakpoint: 480,
          settings: { slidesToShow: 1 }
        }
      ]
    });
  });
// blog section end ================//

// =========== gallery section start ==========//
 $(document).ready(function(){
    $('.gallery').slick({
      slidesToShow: 6,      // একসাথে 4টা image দেখাবে
      slidesToScroll: 1,    // একসাথে 1টা slide হবে
      autoplay: true,       // auto slide চালু
      autoplaySpeed: 2000, 
      speed:2000,
      cssEase: 'ease-in-out',  // প্রতি 2 সেকেন্ডে slide হবে
      infinite: true,       // continuous loop
      arrows: true,         // left-right arrow
      dots: false, 
      pauseOnHover: false,      // navigation dots off
      responsive: [
        {
          breakpoint: 1024,
          settings: { slidesToShow: 3 }
        },
        {
          breakpoint: 768,
          settings: { slidesToShow: 2 }
        },
        {
          breakpoint: 480,
          settings: { slidesToShow: 1 }
        }
      ]
    });
  });
// =========== gallery section end ===========//

// Sign up page start===============


   


//   Scroll ANimation start =============//

  gsap.registerPlugin(ScrollTrigger);

gsap.from(".hero", {
    scrollTrigger: ".hero",
    y: 10,
    opacity: 0,
    duration: 3
});
 gsap.registerPlugin(ScrollTrigger);

gsap.from(".slick", {
    scrollTrigger: ".slick",
    x: 50,
    opacity: 0,
    duration: 3
});

gsap.registerPlugin(ScrollTrigger);
 
gsap.from(".flavour-section", {
    scrollTrigger: ".flavour-section",
    y: 30,
    opacity: 0,
    duration: 3
});

gsap.registerPlugin(ScrollTrigger);
 
gsap.from(".discount", {
    scrollTrigger: ".discount",
    x: 20,
    opacity: 0,
    duration: 3
});

gsap.registerPlugin(ScrollTrigger);
 
gsap.from(".menu-section", {
    scrollTrigger: ".menu-section",
    x: -20,
    opacity: 0,
    duration: 3
});

gsap.registerPlugin(ScrollTrigger);
 
gsap.from(".offer-section", {
    scrollTrigger: ".offer-section",
    xy: 30,
    opacity: 0,
    duration: 3
});

gsap.registerPlugin(ScrollTrigger);
 
gsap.from(".dishes-section", {
    scrollTrigger: ".dishes-section",
    y: -50,
    opacity: 0,
    duration: 3
});

gsap.registerPlugin(ScrollTrigger);
 
gsap.from(".pizza-section", {
    scrollTrigger: ".pizza-section",
    y: 50,
    opacity: 0,
    duration: 3
});

gsap.registerPlugin(ScrollTrigger);
 
gsap.from(".chef-section", {
    scrollTrigger: ".chef-section",
    xy: -20,
    opacity: 0,
    duration: 4
});

gsap.registerPlugin(ScrollTrigger);
 
gsap.from(".blog-section", {
    scrollTrigger: ".blog-section",
    x: 60,
    opacity: 0,
    duration: 3
});
gsap.registerPlugin(ScrollTrigger);

gsap.from(".gallery-section", {
    scrollTrigger: ".gallery-section",
    x: -60,
    opacity: 0,
    duration: 4
});
gsap.registerPlugin(ScrollTrigger);

gsap.from(".exclusive", {
    scrollTrigger: ".exclusive",
    y: -20,
    opacity: 0,
    duration: 3
});

gsap.registerPlugin(ScrollTrigger);

gsap.from("footer-section", {
    scrollTrigger: ".footer-section",
    y: -20,
    opacity: 0,
    duration: 3
});



