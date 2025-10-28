var swiper = new Swiper(".mySwiper", {
  slidesPerView: 3,
  spaceBetween: 30,
  autoplay: {
    delay: 3000, // 3 วินาทีต่อสไลด์
    disableOnInteraction: false, // ให้เล่นต่อแม้ผู้ใช้จะเลื่อนเอง
  },
  loop: true,
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  breakpoints: {
    // เมื่อหน้าจอกว้างน้อยกว่า 640px
    0: {
      slidesPerView: 1,
      spaceBetween: 10,
    },
    // เมื่อหน้าจอกว้างน้อยกว่า 768px
    640: {
      slidesPerView: 2,
      spaceBetween: 20,
    },
    // เมื่อหน้าจอกว้างมากกว่า 1024px
    1024: {
      slidesPerView: 3,
      spaceBetween: 30,
    },
  },
});

var swiper = new Swiper(".mySwiper2", {
  slidesPerView: 1,
  spaceBetween: 30,
  autoplay: {
    delay: 3000, // 3 วินาทีต่อสไลด์
    disableOnInteraction: false, // ให้เล่นต่อแม้ผู้ใช้จะเลื่อนเอง
  },
  loop: true,
  pagination: {
    el: ".swiper-pagination2",
    clickable: true,
  },

});

