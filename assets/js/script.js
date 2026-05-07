'use strict';

/* navbar link active */
const currentPath = window.location.pathname.split("/").pop();
const navbarLinks = document.querySelectorAll(".navbar-link");

navbarLinks.forEach(link => {
  const linkPath = link.getAttribute("href");
  if (linkPath === currentPath || linkPath === "" && currentPath === "index.html") {
    link.classList.add("active");
  }
});

/* fungsi bantu untuk add event */
const addEventOnElem = function (elem, type, callback) {
  if (elem.length > 1) {
    for (let i = 0; i < elem.length; i++) {
      elem[i].addEventListener(type, callback);
    }
  } else {
    elem.addEventListener(type, callback);
  }
};

/* navbar toggle */
const navbar = document.querySelector("[data-navbar]");
const navTogglers = document.querySelectorAll("[data-nav-toggler]");
const navLinks = document.querySelectorAll("[data-nav-link]");
const overlay = document.querySelector("[data-overlay]");
const body = document.body;

const toggleNavbar = function () {
  const isActive = navbar.classList.toggle("active");
  overlay.classList.toggle("active");

  // Hanya kunci scroll saat navbar aktif
  body.style.overflow = isActive ? "hidden" : "";
};

// Tombol untuk buka/tutup navbar (ikon menu dan ikon X)
addEventOnElem(navTogglers, "click", toggleNavbar);

// Tutup navbar saat link diklik
const closeNavbar = function () {
  navbar.classList.remove("active");
  overlay.classList.remove("active");
  body.style.overflow = "";
};

addEventOnElem(navLinks, "click", closeNavbar);
addEventOnElem(overlay, "click", closeNavbar); // klik overlay juga menutup navbar

/* header active when scroll down to 100px */
const header = document.querySelector("[data-header]");
const backTopBtn = document.querySelector("[data-back-top-btn]");

const activeElem = function () {
  if (window.scrollY > 100) {
    header.classList.add("active");
    backTopBtn.classList.add("active");
  } else {
    header.classList.remove("active");
    backTopBtn.classList.remove("active");
  }
}

addEventOnElem(window, "scroll", activeElem);

/* Number Counter */
const counters = document.querySelectorAll(".stats-card .card-title");
const container = document.querySelector(".grid-list");

let activated = false;

window.addEventListener("scroll", () => {
  if (window.scrollY > container.offsetTop - container.offsetHeight - 200 && !activated) {
    counters.forEach((counter, index) => {
      let count = 0;
      const target = parseInt(counter.dataset.count.replace(/,/g, "")); // Hapus koma agar bisa dihitung

      // Kecepatan animasi berbeda untuk setiap card
      const speeds = [60, 20, 30]; // Card 1 lebih cepat, Card 2 sedang, Card 3 lebih lambat
      const speed = speeds[index] || 20; // Default ke 20 jika index melebihi array

      function updateCount() {
        if (count < target) {
          count += Math.ceil(target / 100); // Tambahkan angka bertahap
          if (count > target) count = target; // Pastikan tidak melebihi target
          counter.innerText = count.toLocaleString(); // Format angka dengan koma
          setTimeout(updateCount, speed); // Kecepatan animasi sesuai dengan card
        }
      }
      updateCount();
    });
    activated = true;
  } else if (window.scrollY < container.offsetTop - container.offsetHeight - 500 && activated) {
    counters.forEach(counter => {
      counter.innerText = "0";
    });
    activated = false;
  }
});

/* daftar carousel */
let currentSlide = 0;
let slideCount = getSlideCount();
let articles;

function getSlideCount() {
  if (window.innerWidth <= 600) {
    return 1;
  } else if (window.innerWidth <= 1024) {
    return 2;
  } else {
    return 3;
  }
}

function showSlides() {
  slideCount = getSlideCount();
  articles = document.querySelectorAll('.daftar-article');

  articles.forEach((article, index) => {
    article.style.display = (index >= currentSlide && index < currentSlide + slideCount) ? 'block' : 'none';
  });
}

function nextSlide() {
  if (currentSlide + slideCount < articles.length) {
    currentSlide++;
    showSlides();
  }
}

function prevSlide() {
  if (currentSlide > 0) {
    currentSlide--;
    showSlides();
  }
}

window.addEventListener('load', showSlides);
window.addEventListener('resize', () => {
  currentSlide = 0; // Reset to start on resize
  showSlides();
});

/* animasi keunggulan */
document.addEventListener("DOMContentLoaded", function () {
  const timeline = document.querySelector(".timeline");
  const textBoxes = document.querySelectorAll(".text-box-container");

  let totalBoxes = textBoxes.length;
  let stepHeight = 100 / totalBoxes;
  let currentHeight = 0;

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          let index = [...textBoxes].indexOf(entry.target) + 1;
          currentHeight = stepHeight * index;
          timeline.style.setProperty("--line-height", currentHeight + "%");

          entry.target.classList.add("show");
        }
      });
    },
    { threshold: 1} // Sensitifitas scroll
  );

  textBoxes.forEach((box) => observer.observe(box));
});

