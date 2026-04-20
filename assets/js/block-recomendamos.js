document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.recomendamos-home').forEach(block => {
    const slider = block.querySelector('.recomendamos-home__slider');
    const prevBtns = block.querySelectorAll('.recomendamos-home__arrow--prev');
    const nextBtns = block.querySelectorAll('.recomendamos-home__arrow--next');
    
    const scrollAmount = 320; // ancho de card + gap
    
    const scroll = (direction) => {
      slider.scrollBy({
        left: direction * scrollAmount,
        behavior: 'smooth'
      });
    };
    
    prevBtns.forEach(btn => btn.addEventListener('click', () => scroll(-1)));
    nextBtns.forEach(btn => btn.addEventListener('click', () => scroll(1)));
    
    // Deshabilitar flechas en los extremos
    const updateArrows = () => {
      const isStart = slider.scrollLeft <= 0;
      const isEnd = slider.scrollLeft >= slider.scrollWidth - slider.clientWidth - 10;
      
      prevBtns.forEach(btn => btn.disabled = isStart);
      nextBtns.forEach(btn => btn.disabled = isEnd);
    };
    
    slider.addEventListener('scroll', updateArrows);
    updateArrows();
  });
});