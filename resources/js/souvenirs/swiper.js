var swiper = new Swiper(".mySwiper", {
  slidesPerView: 2,
  spaceBetween: 30,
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
      slidesPerView: 1,
      spaceBetween: 20,
    },
    // เมื่อหน้าจอกว้างมากกว่า 1024px
    1024: {
      slidesPerView: 1,
      spaceBetween: 30,
    },
     1536: {
      slidesPerView:2,
      spaceBetween: 30,
    },
  },
});

var swiper = new Swiper(".mySwiper2", {
  slidesPerView: 2,
  spaceBetween: 30,
  loop: true,
  pagination: {
    el: ".swiper-pagination2",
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
      slidesPerView: 1,
      spaceBetween: 20,
    },
    // เมื่อหน้าจอกว้างมากกว่า 1024px
    1024: {
      slidesPerView: 1,
      spaceBetween: 30,
    },
     1536: {
      slidesPerView:2,
      spaceBetween: 30,
    },
  },
});