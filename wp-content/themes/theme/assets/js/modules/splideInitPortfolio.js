// new Splide(".portfolio.splide", {
//   // autoScroll: {
//   //   speed: 2,
//   // },
//   type: "loop",
//   // focus: "center",
//   // perPage: 1.5,
//   gap: '1.041vw',
//   autoWidth: true,
//   perMove: 1,
//   padding: { left: "49.1145vw", right: "20.3125vw" },
//   breakpoints: {
//     1023.9: {
//       // perPage: 1,
//       gap: '2.604vw',
//       perMove: 1,
//       padding: { left: "346px", right: "37px" },
//     },
//     767.9: {
//       // perPage: 1,
//       gap: '2.4vw',
//       perMove: 1,
//       focus: "center",
//       padding: { left: "4vw", right: "4vw" },
//     },
//   },
// }).mount();


const doctorsSwiper = document.querySelector(".portfolio__swiper");

if (doctorsSwiper) {
  console.log('swiper');
  
  var portfolioSwiper = new Swiper(".portfolio__swiper", {
    loop: true,
    arrows: true,
    // focus: "center",
    slidesPerView: 1,
    breakpoints: {
      0: {
        slidesPerView: 1,
        spaceBetween: 10,
      },
      767.9: {
        slidesPerView: 1,
        spaceBetween: 20,
      },
      1023.9: {
        centeredSlides: true,
        slidesPerView: 3,
        spaceBetween: 20,
      },
    },
    effect: "coverflow",
    // grabCursor: true,
    // slidesPerView: "auto",
    // navigation: {
    //   nextEl: document.querySelector('.portfolio__arrows  .swiper-button-next'),
    //   prevEl: document.querySelector('.portfolio__arrows  .swiper-button-prev'),
    // },
    on: {
      init: function() {
        // Корректировка для loop mode
        setTimeout(() => this.slideTo(2, 0), 100);
      }
    }
  });

  const nextButton = document.querySelector('.portfolio__arrows .swiper-button-next');
  const prevButton = document.querySelector('.portfolio__arrows .swiper-button-prev');
  if (nextButton) {
    nextButton.addEventListener('click', () => {
      portfolioSwiper.slideNext();
    });
  }
  if (prevButton) {
    prevButton.addEventListener('click', () => {
      portfolioSwiper.slidePrev();
    });
  }

}