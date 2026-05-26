document.addEventListener('DOMContentLoaded', function() {
  
  document.querySelectorAll('.wp-block-lazyblock-explorador').forEach(function(wrapper) {
    const block = wrapper.querySelector('.explorador-planes');
    if (!block) return;

    const lista = block.querySelector('.explorador-planes__lista');
    const mapaContenedor = block.querySelector('.explorador-planes__mapa');
    const countEl = block.querySelector('.planes-count');
    const items = block.querySelectorAll('.plan-item');

    if (countEl) countEl.textContent = items.length;

    // ====== 1. INICIO DEL MAPA ======
    let map = null;
    const todosLosMarkers = new Map();
    let marcadoresVisibles = [];

    if (mapaContenedor) {
        map = L.map(mapaContenedor).setView([40.4168, -3.7038], 5);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        items.forEach(item => {
            const lat = item.dataset.lat;
            const lng = item.dataset.lng;
            const id = item.dataset.id;
            if (lat && lng && id) {
                const marker = L.marker([parseFloat(lat), parseFloat(lng)]);
                
				marker.bindPopup(`
					<div class="popup-card">
						<div class="popup-img">
							<img src="${item.dataset.img}" alt="${item.dataset.titulo}">
						</div>
						<div class="popup-body">
							<h4 class="popup-title">${item.dataset.titulo}</h4>
							${item.dataset.promo? `
							<div class="popup-promo">
								<span class="popup-icon">🎁</span>
								${item.dataset.promo}
							</div>` : ''}
							<div class="popup-meta">
								<span class="popup-rating">
									<svg width="16" height="16" viewBox="0 0 24 24" fill="#FBBF24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
									${item.dataset.rating}
								</span>
								<span class="popup-sep">·</span>
								<span class="popup-price">€</span>
								<span class="popup-sep">·</span>
								<span class="popup-city">${item.dataset.ciudadNombre}</span>
							</div>							
							<a href="https://www.google.com/maps?q=${item.dataset.lat},${item.dataset.lng}" target="_blank" class="popup-link"></a>
						</div>
					</div>
				`, {
					minWidth: 210,
					maxWidth: 191,
					className: 'custom-popup'
				});

                todosLosMarkers.set(id, marker);
            }
        });
    }
    // ====== FIN INICIO DEL MAPA ======

    // ====== 2. TOGGLE LISTA/MAPA ======
    block.querySelectorAll('.toggle-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            block.querySelectorAll('.toggle-btn').forEach(b => b.classList.remove('is-active'));
            this.classList.add('is-active');
            const view = this.dataset.view;

            if (view === 'mapa') {
                lista.style.display = 'none';
                mapaContenedor.style.display = 'block';
                setTimeout(() => { if (map) map.invalidateSize(); }, 10);
            } else {
                lista.style.display = 'flex';
                mapaContenedor.style.display = 'none';
            }
        });
    });
    // ====== FIN TOGGLE ======

    // ====== 3. FILTROS Y FUNCIÓN FILTRAR ======
    let filtroCiudad = 'todos';
    let filtroCat = 'todos';
    let filtroPrecio = 'todos';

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
        marcadoresVisibles = [];

        items.forEach(item => {
            const ciudad = item.dataset.ciudad || '';
            const cat = item.dataset.cat || '';
            const precio = item.dataset.precio || '';
            
            const matchCiudad = filtroCiudad === 'todos' || ciudad === filtroCiudad;
            const matchCat = filtroCat === 'todos' || (cat && cat === filtroCat);
            const matchPrecio = filtroPrecio === 'todos' || precio === filtroPrecio;
            
            const mostrar = matchCiudad && matchCat && matchPrecio;
            const marker = todosLosMarkers.get(item.dataset.id);
            
            if (mostrar) {
                item.style.display = 'grid';
                visibles++;
                if (marker) {
                    map.addLayer(marker);
                    marcadoresVisibles.push(marker);
                }
            } else {
                item.style.display = 'none';
                if (marker) map.removeLayer(marker);
            }
        });
        
        if (countEl) countEl.textContent = visibles;

        // Auto-zoom solo si el mapa está visible
        if (mapaContenedor.offsetParent !== null && map) {
            if (marcadoresVisibles.length > 0) {
                const grupo = new L.featureGroup(marcadoresVisibles);
                map.fitBounds(grupo.getBounds().pad(0.15));
            } else {
                map.setView([40.4168, -3.7038], 5);
            }
        }
    }
    // ====== FIN FILTROS ======

    // ====== 4. ESTADO INICIAL Y CLICK EN CARD ======
    // Estado inicial en móvil: mostrar lista, ocultar mapa
    if (window.innerWidth <= 1024) {
        lista.style.display = 'flex';
        mapaContenedor.style.display = 'none';
    } else {
        lista.style.display = 'flex';
        mapaContenedor.style.display = 'block';
    }

    // Click en card
    items.forEach(item => {
        item.addEventListener('click', function() {
            items.forEach(i => i.classList.remove('is-active'));
            this.classList.add('is-active');
        });
    });

    // Ejecutar filtro inicial
    filtrar();
    // ====== FIN ======

  });

});