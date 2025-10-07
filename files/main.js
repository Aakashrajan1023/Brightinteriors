//  navbar-sticky 
 
window.addEventListener("scroll", function(event){
let scroll = this.scrollY;

if(scroll > 120) {
   document.querySelector(".main-header").classList.add("sticky")
} else {
   document.querySelector(".main-header").classList.remove("sticky")
}
});

// fixed-icons

window.addEventListener("scroll", function(event){
let scroll = this.scrollY;

if(scroll > 250) {
 document.querySelector(".backToTopBtn").classList.add("active")
    
} else {
    document.querySelector(".backToTopBtn").classList.remove("active")
}
});

document.addEventListener('DOMContentLoaded', function() {
    const scrollToTopBtn = document.getElementById('scrollToTopBtn');

    if (scrollToTopBtn) {
        scrollToTopBtn.addEventListener('click', function() {
            window.scrollTo(0, 0);
        });
    }
});

// rating counter section

let targetElements = document.querySelectorAll(".counter")
let animationTiming = 3000;

targetElements.forEach((targetElements)=>{
    let valueOne = 0;
    let valueTwo = parseInt(targetElements.getAttribute("data-target"));
    let timing = Math.floor(animationTiming/valueTwo);

    let counter = setInterval(function(){
        valueOne += 1;
        targetElements.textContent=valueOne;
        if(valueOne == valueTwo){
            clearInterval(counter);
        }
    },timing)
})


if (window.innerWidth > 992) {
    $('.nav-item.dropdown').hover(
      function () {
        $(this).find('.dropdown-toggle').attr('aria-expanded', 'true');
        $(this).find('.dropdown-menu').addClass('show');
      },
      function () {
        $(this).find('.dropdown-toggle').attr('aria-expanded', 'false');
        $(this).find('.dropdown-menu').removeClass('show');
      }
    );
  }



  

 


