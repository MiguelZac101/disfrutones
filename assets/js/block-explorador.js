document.addEventListener('DOMContentLoaded', function() {
  
  // Busca todos los bloques explorador en la página
  document.querySelectorAll('.wp-block-lazyblock-explorador').forEach(function(wrapper) {
    const block = wrapper.querySelector('.explorador-planes');
    if (!block) return;

    const lista = block.querySelector('.explorador-planes__lista');
    const mapa = block.querySelector('.explorador-planes__mapa');
    const countEl = block.querySelector('.planes-count');
    const items = block.querySelectorAll('.plan-item');

    if (countEl) countEl.textContent = items.length;

    // Toggle Lista/Mapa
    block.querySelectorAll('.toggle-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        block.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('is-active'));
        this.classList.add('is-active');
        const view = this.dataset.view;
        
        if (window.innerWidth <= 1024) {
          if (view === 'mapa') {
            lista.style.display = 'none';
            mapa.style.display = 'block';
          } else {
            lista.style.display = 'flex';
            mapa.style.display = 'none';
          }
        } else {
          // Desktop: siempre se ven ambos
          lista.style.display = 'flex';
          mapa.style.display = 'block';
        }
      });
    });

    let filtroCiudad = 'todos';
    let filtroCat = 'todos';
    let filtroPrecio = 'todos';

    // Filtros
    block.querySelectorAll('.filtro-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const grupo = this.parentElement;
        grupo.querySelectorAll('.filtro-btn').forEach(b => b.classList.remove('is-active'));
        this.classList.add('is-active');
        
        if (this.dataset.ciudad) filtroCiudad = this.dataset.ciudad;
        if (this.dataset.cat) filtroCat = this.dataset.cat;
        if (this.dataset.precio) filtroPrecio = this.dataset.precio;
        
        filtrar();
      });
    });

    function filtrar() {
  let visibles = 0;
  items.forEach(item => {
    const ciudad = item.dataset.ciudad || '';
    const cat = item.dataset.cat || '';
    const precio = item.dataset.precio || '';
    
    const matchCiudad = filtroCiudad === 'todos' || ciudad === filtroCiudad;
    const matchCat = filtroCat === 'todos' || (cat && cat === filtroCat);
    const matchPrecio = filtroPrecio === 'todos' || precio === filtroPrecio;
    
    if (matchCiudad && matchCat && matchPrecio) {
      item.style.display = 'grid';
      visibles++;
    } else {
      item.style.display = 'none';
    }
    
  });
  if (countEl) countEl.textContent = visibles;
}

    // Click en card
    items.forEach(item => {
      item.addEventListener('click', function() {
        items.forEach(i => i.classList.remove('is-active'));
        this.classList.add('is-active');
      });
    });

  });

});