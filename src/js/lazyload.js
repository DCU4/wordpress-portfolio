
// const lazyLoads = document.querySelectorAll('img.lazy-load');

// window.addEventListener('load', ()=> {
//   lazyLoadImages(lazyLoads);
// });

// const lazyLoadImages = (images) => {
//   const options = {
//     rootMargin: '0px',
//     threshold: 0.1
//   };
  
//   const handleIntersection = (entries, observer) => {
//     entries.forEach(entry => {
//       if(entry.intersectionRatio > 0.1 && entry.target.dataset.src != '') {
//         if (entry.target.dataset.src) {
//           entry.target.src = entry.target.dataset.src;
//         }
//         entry.target.classList.add('lazy-loaded');
//         observer.unobserve(entry.target);
//       }
//     });
//   };
  
//   const observer = new IntersectionObserver(handleIntersection, options);
  
//   document.addEventListener("DOMContentLoaded", function() {
//     if ("IntersectionObserver" in window) {
//       images.forEach((img) => {
//         observer.observe(img);
//       });
//     }
//   });
  
//   document.addEventListener("scroll", function() {
//     if ("IntersectionObserver" in window) {
//       images.forEach((img) => {
//         observer.observe(img);
//       });
//     }
//   });
// };
